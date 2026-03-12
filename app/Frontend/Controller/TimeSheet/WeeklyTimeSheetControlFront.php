<?php

namespace Bookingor\Frontend\Controller\TimeSheet;

use Bookingor\Frontend\Controller\TimeSheet\ServiceTimeSheetControlFront;

class WeeklyTimeSheetControlFront
{
	private static $bookingorDb;
	public static $f_staff_time_sheet;
	public static $f_service;
	public static $f_service_time_sheet;
	public static $f_business_time_sheet;
	public static $dp_prefix = "bookingor_";
	public static $staff_slot_availability = 'one_at_a_time';

	/**
	 * Ajax function to get the weekly time sheet of a service.
	 * 
	 * @package bookingor
	 * @since 1.0.0
	 */
	public function bookingor_front_business_weekly_time_sheet()
	{
		$response  = new \stdclass();
		$response->success = false;
		global $wpdb;
		self::$bookingorDb = $wpdb;
		$staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$service = $wpdb->prefix . self::$dp_prefix . 'services';
		$get_id = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$slot_booked = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
		$business_time_sheet = get_option("bookingor_business_hours");
		$service_get_id = isset($_REQUEST['service_id_only']) ? intval($_REQUEST['service_id_only']) : 0;
		$staff_get_id = isset($_REQUEST['staff_id_only']) ? intval($_REQUEST['staff_id_only']) : 0;
		$date_get_day = isset($_REQUEST['get_days']) ? intval($_REQUEST['get_days']) : 0;
		if (isset($_POST['nonce'])) {
			if (!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'bookingor_ajax_nonce')) {
				$response = [
					'status' => htmlspecialchars('error'),
					'message' => htmlspecialchars('Nonce verification failed.')
				];
				echo wp_json_encode($response);
			}
		}

		$date_full = sanitize_text_field(wp_unslash($_POST['get_date'] ?? ""));
		$get_business_time = sanitize_text_field(isset($_POST['get_business_time'])) ? sanitize_text_field(wp_unslash($_POST['get_business_time'])) : 0;
		$get_time_format = get_option("bookingor_time_format");
		$extra_durations = array();
		if (isset($_POST['get_extra']) && is_array($_POST['get_extra'])) {
			$extra_durations = map_deep(wp_unslash($_POST['get_extra'] ?? ''), 'sanitize_text_field');

			$extra_durations = array_map(function ($value) {
				return $value * 60;
			}, $extra_durations);
		}
		if (!empty($service_get_id)) {
			$response =   self::$bookingorDb->get_row(
				$wpdb->prepare("SELECT 
				service_icon, 
				service_name, 
				service_description, 
				category_get_id, 
				service_cost, 
				service_deposit, 
				service_deposit_type, 
				service_tax, 
				service_duration, 
				service_duration_type, 
				timeslot_length, 
				service_slot_increment, 
				padding_before, 
				padding_after, 
				service_capacity_min, 
				service_capacity_max, 
				recurring_status, 
				recurring_type, 
				recurring_payment, 
				service_cancel_booking_time, 
				service_allow_booking_time, 
				single_booking_only_slot, 
				service_time_sheet, 
				wc_id, 
				status 
			FROM 
				{$wpdb->prefix}bookingor_services 
			WHERE 
				service_id = %d", $service_get_id)
			);
		}
		// find capacity 1 or greater than 1
		$find_capacity = self::$bookingorDb->get_results($wpdb->prepare(
			"SELECT 
				sb.service_get_id, 
				sb.staff_get_id, 
				sb.start_time, 
				sb.end_time, 
				sb.picked_date, 
				SUM(sb.people_count) AS total_people_count, 
				s.service_capacity_max 
			FROM 
				{$wpdb->prefix}bookingor_booked_appointment sb 
			LEFT JOIN 
				{$wpdb->prefix}bookingor_services s ON s.service_id = sb.service_get_id 
			WHERE 
				sb.picked_date = %s AND sb.service_get_id = %d 
			GROUP BY 
				sb.service_get_id, sb.end_time, sb.start_time",
			$date_full,
			$service_get_id
		));
		// find booked slots
		$find_booked_slot = self::$bookingorDb->get_results($wpdb->prepare(
			"SELECT 
			start_time, 
			end_time
		FROM 
			{$wpdb->prefix}bookingor_booked_appointment  
		WHERE 
			picked_date = %s",
			$date_full
		));
		$serviceDuration_Type = null;
		$service_start_time_slot = null;
		if (isset($response) && !empty($response)) {
			if (isset($response->service_duration)) {
				$service_duration = $response->service_duration;
			}
			if (isset($response->padding_before)) {
				$service_buffer_before = $response->padding_before;
			}
			if (isset($response->padding_after)) {
				$service_buffer_after = $response->padding_after;
			}
			if (isset($response->service_slot_increment)) {
				$service_time_slot_ON = $response->service_slot_increment;
			}
			if (isset($response->timeslot_length) && !empty($response->timeslot_length)) {
				$service_start_time_slot = $response->timeslot_length;
			}
			if (isset($response->service_capacity_max)) {
				$serviceSlot_capacity_max = $response->service_capacity_max;
			}
			if (isset($response->service_duration_type) && !empty($response->service_duration_type)) {
				$serviceDuration_Type = $response->service_duration_type;
			}
		}
		$get_dats = str_replace('\\', '', $business_time_sheet);

		$bookedTimeSlot = [];
		$findTotalCapacity = [];
		foreach ($find_capacity as $capacity) {
			$serviceCapacity = $capacity->service_capacity_max;
			$peopleCount = $capacity->total_people_count;
			$bookStart = strtotime($capacity->start_time);
			$bookEnd = strtotime($capacity->end_time);
			$findTotalCapacity[] = [$serviceCapacity, $peopleCount, $bookStart, $bookEnd];
		}
		foreach ($find_booked_slot as $booked) {
			$bookStart = strtotime($booked->start_time);
			$bookEnd = strtotime($booked->end_time);
			$bookedTimeSlot[] = [$bookStart, $bookEnd];
		}


		function checkBreakTimeBusiness($StartTime, $breakTimestamps)
		{
			if (!empty($breakTimestamps)) {
				$isBreak = false;
				foreach ($breakTimestamps as $break) {
					if ($StartTime > $break[0] && $StartTime < $break[1]) {
						$isBreak = true;
						break;
					}
				}
				if ($isBreak) {
					return $break[1];
				}
			}
			return $StartTime;
		}
		function checkBookedTimecapBusiness($StartTime, $findTotalCapacity)
		{
			// print_r($findTotalCapacity);
			if (!empty($findTotalCapacity)) {
				foreach ($findTotalCapacity as $capacity) {
					$serviceCapacity = $capacity[0];
					$peopleCount = $capacity[1];
					$bookStart = $capacity[2];
					$bookEnd = $capacity[3];
					if ($serviceCapacity <= $peopleCount && $serviceCapacity > 1) {
						if ($StartTime > $bookStart && $StartTime < $bookEnd) {
							return $bookEnd; // Return the end time as a timestamp
						}
					} else if ($serviceCapacity <= $peopleCount && $serviceCapacity <= 1) {
						if ($StartTime > $bookStart && $StartTime < $bookEnd) {
							return $bookEnd; // Return the end time as a timestamp
						}
					}
				}
				return $StartTime;
			}
		}
		if ($serviceDuration_Type === "minute" || $serviceDuration_Type === "hour") {
			foreach (json_decode($get_dats)  as $innerKey => $innerValue) {

				if ($date_get_day === ($innerKey + 1) || $innerKey === 6) {
					$weekly_time = [];
					foreach ($innerValue as $dayKey => $dayValue) {
						$StartTime   = !empty($dayValue[0]) ? strtotime($dayValue[0]) : ""; //Get Timestamp
						$EndTime     = !empty($dayValue[1]) ? strtotime($dayValue[1]) : ""; //Get Timestamp
						$AddDuration = $service_duration * 60; // Add Duration
						$bufferEnd   = $service_buffer_after * 60;   // Add end buffer time
						$bufferStart = $service_buffer_before * 60; // Add start buffer time
						$timeSlots   = $service_start_time_slot * 60; // Time Slot After Every in services
						$breakTimestamps = [];
						function applyExtraDurations($StartTime, $AddDuration, $extra_durations, $bufferStart = 0, $bufferEnd = 0)
						{
							$totalExtraDuration = array_sum($extra_durations);
							$newStartTime = $StartTime + $AddDuration + $totalExtraDuration + $bufferStart + $bufferEnd;
							return $newStartTime;
						}
						if (!empty($innerValue->breaks)) {
							foreach ($innerValue->breaks as $break) {
								$breakStart = strtotime($break[0]);
								$breakEnd = strtotime($break[1]);
								$breakTimestamps[] = [$breakStart, $breakEnd];
							}
							function checkBookedTime($StartTime, $bookedTimeSlot)
							{
								if (!empty($bookedTimeSlot)) {
									$isBooked = false;
									foreach ($bookedTimeSlot as $booked) {
										if ($StartTime >= $booked[0] && $StartTime < $booked[1]) {
											$isBooked = true;
											break;
										}
									}
									if ($isBooked) {
										return $booked[1]; // Return the end time as a timestamp
									}
								}
								return $StartTime;
							}
							while ($StartTime < $EndTime) {
								if ($service_time_slot_ON === "0") {
									if (isset($bufferEnd) && $bufferEnd > 0) {
										if ($StartTime < $EndTime) {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $AddDuration + $bufferStart)];
											$StartTime  += $AddDuration + $bufferEnd + $bufferStart; //add end buffer time
											$StartTime = checkBreakTimeBusiness($StartTime, $breakTimestamps);
											if (!empty($findTotalCapacity)) {
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										}
									} else if (isset($bufferStart) && $bufferStart > 0) {
										if ($StartTime < $EndTime) {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $AddDuration + $bufferStart)];
											$StartTime  += $AddDuration + $bufferStart + $bufferEnd;
											$StartTime = checkBreakTimeBusiness($StartTime, $breakTimestamps);
										}
									}
									// slot increment toggle off. no end buffer, no buffer start
									else if ($StartTime < $EndTime) {
										if (!empty($extra_durations)) {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime), date($get_time_format, $StartTime + $AddDuration + array_sum($extra_durations))];
											$StartTime += $AddDuration;
											$StartTime += array_sum($extra_durations); // assuming $extra_durations is an array
											$StartTime = checkBreakTimeBusiness($StartTime, $breakTimestamps);
											if (!empty($findTotalCapacity)) {
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										} else if (!empty($breakTimestamps)) {
											$isBreak = false;
											foreach ($breakTimestamps as $break) {
												if ($StartTime >= $break[0] && $StartTime < $break[1]) {
													$isBreak = true;
													break;
												}
											}
											// If not a break, add split timing
											if (!$isBreak) {
												$weekly_time[$dayKey][] = [date('h:i A', $StartTime), date('h:i A', $StartTime + $AddDuration)];
												$StartTime += $AddDuration;
												if (!empty($findTotalCapacity)) {
													$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
												}
											} else {
												$StartTime = $break[1];
												if (!empty($findTotalCapacity)) {
													$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
												}
											}
										} else if (!empty($bookedTimeSlot)) {
											$isBooked = false;
											foreach ($bookedTimeSlot as $booked) {
												if ($StartTime >= $booked[0] && $StartTime < $booked[1]) {
													$isBooked = true;
													$lastBooked = $booked;
													break;
												}
											}
											// If not a break, add split timing
											if (!$isBooked) {
												$weekly_time[$dayKey][] = [date('h:i A', $StartTime), date('h:i A', $StartTime + $AddDuration)];
												$StartTime += $AddDuration;
												if (!empty($findTotalCapacity)) {
													$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
												}
											} else {
												$StartTime = $booked[1];
												if (!empty($findTotalCapacity)) {
													$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
												}
											}
											// if ($value->service_capacity_max <= $value->total_people_count && $value->service_capacity_max > 1) {
											// }
										} else {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime), date($get_time_format, $StartTime + $AddDuration)];
											$StartTime  += $AddDuration;
											$StartTime = checkBreakTimeBusiness($StartTime, $breakTimestamps);
											if (!empty($findTotalCapacity)) {
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										}
									}
								} else {
									// start time slot increment toggle on
									if (isset($timeSlots) && $timeSlots > 0) {
										if (isset($bufferEnd)) {  // if buffer after has time set
											if ($StartTime < $EndTime) {
												$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $timeSlots + $bufferStart)];
												$StartTime  += $timeSlots + $bufferEnd + $bufferStart; //add end buffer time
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										}
										if (isset($bufferStart)) { // if buffer before has valid time
											if ($StartTime < $EndTime) {
												$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $timeSlots + $bufferStart)];
												$StartTime  += $timeSlots + $bufferStart + $bufferEnd;
												$StartTime = checkBreakTimeBusiness($StartTime, $breakTimestamps);
											}
										} else { // No buffer start. No buffer end. with start time slot toggle on
											$weekly_time[$dayKey][] = date($get_time_format, $StartTime);
											if ($StartTime < $EndTime) {
												$weekly_time[$dayKey][] = date($get_time_format, $StartTime + $timeSlots);
												$StartTime  += $timeSlots;
												$StartTime = checkBreakTimeBusiness($StartTime, $breakTimestamps);
											}
										}
									}
								}
								// Check if current time is within a break
							}
							if ($weekly_time[$dayKey] === null || $dayValue == "off") {
								echo wp_json_encode(["success" => false, "error" => "No Availability, Try another Date"]);
								die();
							} else {
								echo wp_json_encode($weekly_time[$dayKey]);
								die();
							}
						} else if (empty($innerValue->breaks)) {
							while ($StartTime < $EndTime) {
								// 0/ null means start time slot increment toggle off 
								if ($service_time_slot_ON === "0") {
									if (isset($bufferEnd) && $bufferEnd > 0) {
										if ($StartTime < $EndTime) {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $AddDuration + $bufferStart + array_sum($extra_durations))];
											$StartTime  += $AddDuration + $bufferEnd + $bufferStart; //add end buffer time
											$StartTime += array_sum($extra_durations); // assuming $extra_durations is an array
											if (!empty($findTotalCapacity)) {
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										}
									} else if (isset($bufferStart) && $bufferStart > 0) {
										if ($StartTime < $EndTime) {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $AddDuration + $bufferStart + array_sum($extra_durations))];
											$StartTime  += $AddDuration + $bufferStart + $bufferEnd;
											$StartTime += array_sum($extra_durations); // assuming $extra_durations is an array
											if (!empty($findTotalCapacity)) {
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										}
									}
									// slot increment toggle off. no end buffer, no buffer start
									else if ($StartTime < $EndTime) {
										if (!empty($extra_durations)) {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $AddDuration + array_sum($extra_durations) + $bufferStart)];
											$StartTime += $AddDuration + $bufferStart + $bufferEnd;
											$StartTime += array_sum($extra_durations); // assuming $extra_durations is an array
											if (!empty($findTotalCapacity)) {
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										} else if (!empty($findTotalCapacity)) {
											$isBooked = false;
											foreach ($bookedTimeSlot as $booked) {
												if ($StartTime >= $booked[0] && $StartTime < $booked[1]) {
													$isBooked = true;
													$lastBooked = $booked;
													break;
												}
											}
											// If not a break, add split timing
											if (!$isBooked) {
												$weekly_time[$dayKey][] = [date('h:i A', $StartTime), date('h:i A', $StartTime + $AddDuration)];
												$StartTime += $AddDuration;
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											} else {
												$StartTime = $booked[1];
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										} else {
											$weekly_time[$dayKey][] = [date($get_time_format, $StartTime), date($get_time_format, $StartTime + $AddDuration)];
											$StartTime  += $AddDuration;
											if (!empty($findTotalCapacity)) {
												$StartTime = checkBookedTimecapBusiness($StartTime, $findTotalCapacity);
											}
										}
									}
								} else {
									// start time slot increment toggle on
									if (isset($timeSlots) && $timeSlots > 0) {
										if (isset($bufferEnd)) {  // if buffer after has time set
											if ($StartTime < $EndTime) {
												$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $timeSlots + $bufferStart)];
												$StartTime  += $timeSlots + $bufferEnd + $bufferStart; //add end buffer time
											}
										}
										if (isset($bufferStart)) { // if buffer before has valid time
											if ($StartTime < $EndTime) {
												$weekly_time[$dayKey][] = [date($get_time_format, $StartTime + $bufferStart), date($get_time_format, $StartTime + $timeSlots + $bufferStart)];
												$StartTime  += $timeSlots + $bufferStart + $bufferEnd;
											}
										} else { // No buffer start. No buffer end. with start time slot toggle on
											$weekly_time[$dayKey][] = date($get_time_format, $StartTime);
											if ($StartTime < $EndTime) {
												$weekly_time[$dayKey][] = date($get_time_format, $StartTime + $timeSlots);
												$StartTime  += $timeSlots;
											}
										}
									}
								}
							}
							if ($dayValue == "off" || $weekly_time[$dayKey] === null || empty($weekly_time[$dayKey])) {
								echo wp_json_encode(["success" => false, "error" => htmlspecialchars("No Availability, Try another Date")]);
								die();
							} else {
								echo wp_json_encode($weekly_time[$dayKey]);
								die();
							}
						}
					}
				}
			}
		}
	}	
}
