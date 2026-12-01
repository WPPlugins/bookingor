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
	 * Determine whether a stored weekday schedule value represents an off/closed day.
	 *
	 * @param mixed $dayValue
	 * @return bool
	 */
	private static function is_day_off_value($dayValue)
	{
		return $dayValue === 1
			|| $dayValue === '1'
			|| $dayValue === 'off'
			|| !is_array($dayValue)
			|| empty($dayValue[0])
			|| empty($dayValue[1]);
	}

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
		$staff = $wpdb->prefix . self::$dp_prefix . 'staff_add';
		$service = $wpdb->prefix . self::$dp_prefix . 'services';
		$get_id = $wpdb->prefix . self::$dp_prefix . 'staff_assign_service';
		$slot_booked = $wpdb->prefix . self::$dp_prefix . 'booked_appointment';
		$business_time_sheet = get_option("bookingor_business_hours");

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified elsewhere.
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified elsewhere.
		$service_get_id = isset($_REQUEST['service_id_only']) ? intval($_REQUEST['service_id_only']) : 0;
		$date_get_day = isset($_REQUEST['get_days']) ? intval($_REQUEST['get_days']) : 0;
		$date_full = sanitize_text_field(wp_unslash(isset($_POST['get_date']) ? $_POST['get_date'] : ''));
		$get_end_date = sanitize_text_field(wp_unslash($_POST['get_end_date'] ?? ""));
		$req_start_date = sanitize_text_field(wp_unslash($_POST['start_date'] ?? $_POST['get_start_date'] ?? $_REQUEST['start_date'] ?? ""));
		$req_end_date = sanitize_text_field(wp_unslash($_POST['end_date'] ?? $_POST['get_end_date'] ?? $_REQUEST['end_date'] ?? ""));
		$get_time_format = get_option("bookingor_time_format");


		if (!empty($service_get_id)) {
			$response =   $wpdb->get_row(
				$wpdb->prepare("SELECT 
				service_icon, 
				service_name, 
				category_get_id, 
				service_cost, 
				service_duration, 
				service_duration_type,
				wc_id, 
				status 
			FROM 
				{$wpdb->prefix}bookingor_services 
			WHERE 
				service_id = %d", $service_get_id)
			);
		}

		if (!empty($req_start_date) && !empty($req_end_date)) {
			$find_capacity_range = $wpdb->get_results($wpdb->prepare(
				"SELECT 
					sb.service_get_id, 
					sb.staff_get_id, 
					sb.start_time, 
					sb.end_time, 
					sb.picked_date, 
					SUM(sb.people_count) AS total_people_count
				FROM 
					{$wpdb->prefix}bookingor_booked_appointment sb 
				LEFT JOIN 
					{$wpdb->prefix}bookingor_services s ON s.service_id = sb.service_get_id 
				WHERE 
					sb.picked_date BETWEEN %s AND %s AND sb.service_get_id = %d 
				GROUP BY 
					sb.service_get_id, sb.picked_date, sb.end_time, sb.start_time",
				$req_start_date,
				$req_end_date,
				$service_get_id
			));

			$find_booked_slot_range = $wpdb->get_results($wpdb->prepare(
				"SELECT 
					start_time, 
					end_time,
					picked_date,
					picked_date_end
				FROM 
					{$wpdb->prefix}bookingor_booked_appointment  
				WHERE 
					picked_date <= %s AND COALESCE(picked_date_end, picked_date) >= %s",
				$req_end_date,
				$req_start_date
			));

			$slots_cache = [];
			$current_ts = strtotime($req_start_date);
			$end_ts = strtotime($req_end_date);

			while ($current_ts <= $end_ts) {
				$curr_date_str = date('Y-m-d', $current_ts);
				$slots_cache[$curr_date_str] = self::calculate_day_slots(
					$curr_date_str,
					$response,
					$business_time_sheet,
					$find_booked_slot_range,
					$find_capacity_range,
					$get_time_format
				);
				$current_ts = strtotime('+1 day', $current_ts);
			}

			echo wp_json_encode([
				"success" => true,
				"slots" => $slots_cache
			]);
			die();
		}
		// find capacity 1 or greater than 1
		$find_capacity = $wpdb->get_results($wpdb->prepare(
			"SELECT 
				sb.service_get_id, 
				sb.staff_get_id, 
				sb.start_time, 
				sb.end_time, 
				sb.picked_date, 
				SUM(sb.people_count) AS total_people_count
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
		if (empty($get_end_date)) {
			$get_end_date = $date_full;
		}
		// find booked slots
		$find_booked_slot = $wpdb->get_results($wpdb->prepare(
			"SELECT 
			start_time, 
			end_time,
			picked_date,
			picked_date_end
		FROM 
			{$wpdb->prefix}bookingor_booked_appointment  
		WHERE 
			picked_date <= %s AND COALESCE(picked_date_end, picked_date) >= %s",
			$get_end_date,
			$date_full
		));

		$serviceDuration_Type = null;
		$service_start_time_slot = null;
		if (isset($response) && !empty($response)) {
			if (isset($response->service_duration)) {
				$service_duration = $response->service_duration;
			}
			if (isset($response->service_duration_type) && !empty($response->service_duration_type)) {
				$serviceDuration_Type = $response->service_duration_type;
			}
		}
		$get_dats = str_replace('\\', '', $business_time_sheet);

		$bookedTimeSlot = [];
		$findTotalCapacity = [];
		foreach ($find_capacity as $capacity) {
			$serviceCapacity = 1;
			$peopleCount = $capacity->total_people_count;
			$findTotalCapacity[] = [$serviceCapacity, $peopleCount];
		}
		foreach ($find_booked_slot as $booked) {
			$bookStart = strtotime($booked->start_time);
			$bookEnd = strtotime($booked->end_time);
			$bookedTimeSlot[] = [$bookStart, $bookEnd];
		}

		function checkBookedTimecapBusiness($StartTime, $bookedTimeSlot, $findTotalCapacity)
		{
			if (!empty($findTotalCapacity)) {
				foreach ($findTotalCapacity as $capacity) {
					if ($capacity[0] <= $capacity[1] && $capacity[0] > 1) {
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
					} else if ($capacity[0] <= $capacity[1] && $capacity[0] <= 1) {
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
					}
					return $StartTime;
				}
			}
		}
		if ($serviceDuration_Type === "minute" || $serviceDuration_Type === "hour") {
			foreach (json_decode($get_dats)  as $innerKey => $innerValue) {

				if ($innerKey === ($date_get_day === 0 ? 6 : $date_get_day - 1)) {
					$weekly_time = [];
					foreach ($innerValue as $dayKey => $dayValue) {
						if ($dayKey === 'breaks') {
							continue;
						}
						if (self::is_day_off_value($dayValue)) {
							echo wp_json_encode(["success" => false, "error" => "No Availability, Try another Date"]);
							die();
						}
						$StartTime   = strtotime($dayValue[0]); //Get Timestamp
						$EndTime     = strtotime($dayValue[1]); //Get Timestamp
						$AddDuration = $service_duration * 60; // Add Duration
						$breakTimestamps = [];

						if (empty($innerValue->breaks)) {
							while ($StartTime < $EndTime) {
								// 0/ null means start time slot increment toggle off 
								if ($StartTime < $EndTime) {
									if (!empty($bookedTimeSlot) && !empty($findTotalCapacity)) {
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
											$weekly_time[$dayKey][] = [date_i18n('h:i A', $StartTime), date_i18n('h:i A', $StartTime + $AddDuration)];
											$StartTime += $AddDuration;
											$StartTime = checkBookedTimecapBusiness($StartTime, $bookedTimeSlot, $findTotalCapacity);
										} else {
											$StartTime = $booked[1];
											$StartTime = checkBookedTimecapBusiness($StartTime, $bookedTimeSlot, $findTotalCapacity);
										}
									} else {
										$weekly_time[$dayKey][] = [date_i18n($get_time_format, $StartTime), date_i18n($get_time_format, $StartTime + $AddDuration)];
										$StartTime  += $AddDuration;
										if (!empty($bookedTimeSlot) && !empty($findTotalCapacity)) {
											$StartTime = checkBookedTimecapBusiness($StartTime, $bookedTimeSlot, $findTotalCapacity);
										}
									}
								} else {
									// start time slot increment toggle on
									if (isset($timeSlots) && $timeSlots > 0) {
										// No buffer start. No buffer end. with start time slot toggle on
										$weekly_time[$dayKey][] = date_i18n($get_time_format, $StartTime);
										if ($StartTime < $EndTime) {
											$weekly_time[$dayKey][] = date_i18n($get_time_format, $StartTime + $timeSlots);
											$StartTime  += $timeSlots;
										}
									}
								}
							}
							if (empty($weekly_time[$dayKey])) {
								echo wp_json_encode(["success" => false, "error" => "No Availability, Try another Date"]);
								die();
							} else {
								echo wp_json_encode($weekly_time[$dayKey]);
								die();
							}
						}
					}
				}
			}
		} else if ($serviceDuration_Type === "day" || $serviceDuration_Type === "week" || $serviceDuration_Type === "monthly") {
			foreach (json_decode($get_dats)  as $innerKey => $innerValue) {

				if ($innerKey === ($date_get_day === 0 ? 6 : $date_get_day - 1)) {
					$weekly_time = [];
					foreach ($innerValue as $dayKey => $dayValue) {
						if ($dayKey === 'breaks') {
							continue;
						}

						if (self::is_day_off_value($dayValue)) {
							echo wp_json_encode(["success" => false, "error" => "No Availability, Try another Date"]);
							die();
						}
						// Check if the slot is already booked
						if (!empty($find_booked_slot)) {
							echo wp_json_encode(["success" => false, "error" => "No Availability, Try another Date"]);
							die();
						}

						$StartTime   = !empty($dayValue[0]) ? strtotime($dayValue[0]) : ""; //Get Timestamp
						$EndTime     = !empty($dayValue[1]) ? strtotime($dayValue[1]) : ""; //Get Timestamp

						if ($StartTime < $EndTime) {
							// Calculate End Date
							// Assuming $date_full is the start date Y-m-d
							// Duration type: day, week, minute
							$duration_type_str = $serviceDuration_Type;
							if ($serviceDuration_Type == 'monthly') {
								$duration_type_str = 'month';
							}

							$modify_string = "+ " . (int)$service_duration . " " . $duration_type_str . "s";
							$show_start_Date = $date_full;
							$show_end_date = $get_end_date;

							// For 'day', 'week', 'minute' in this block, we show the full business day
							// start time and end time, plus the calculated end date.
							$weekly_time[$dayKey][] = [
								date_i18n($get_time_format, $StartTime),
								date_i18n($get_time_format, $EndTime),
								$date_full,
								$get_end_date

							];

							echo wp_json_encode($weekly_time[$dayKey]);
							die();
						} else {
							echo wp_json_encode(["success" => false, "error" => "No Availability, Try another Date"]);
							die();
						}
					}
				}
			}
		}
	}

	public static function calculate_day_slots(
		$date_full,
		$service_info,
		$business_hours,
		$all_booked_slots,
		$all_capacity_slots,
		$get_time_format
	) {
		if (empty($date_full)) {
			return [];
		}

		$ds = strtotime($date_full);
		if (!$ds) {
			return [];
		}

		$date_get_day = intval(date('w', $ds)); // 0 = Sunday, 1 = Monday, ... 6 = Saturday

		$serviceDuration_Type = null;
		$service_duration = 0;
		if (!empty($service_info)) {
			if (isset($service_info->service_duration)) {
				$service_duration = $service_info->service_duration;
			}
			if (isset($service_info->service_duration_type) && !empty($service_info->service_duration_type)) {
				$serviceDuration_Type = $service_info->service_duration_type;
			}
		}

		$get_dats = is_string($business_hours) ? str_replace('\\', '', $business_hours) : json_encode($business_hours);

		$findTotalCapacity = [];
		foreach ($all_capacity_slots as $capacity) {
			if (isset($capacity->picked_date) && $capacity->picked_date === $date_full) {
				$serviceCapacity = 1;
				$peopleCount = $capacity->total_people_count;
				$findTotalCapacity[] = [$serviceCapacity, $peopleCount];
			}
		}

		$bookedTimeSlot = [];
		foreach ($all_booked_slots as $booked) {
			$b_start_date = isset($booked->picked_date) ? $booked->picked_date : $date_full;
			$b_end_date = isset($booked->picked_date_end) && !empty($booked->picked_date_end) ? $booked->picked_date_end : $b_start_date;
			if ($date_full >= $b_start_date && $date_full <= $b_end_date) {
				$bookStart = strtotime($date_full . ' ' . $booked->start_time);
				$bookEnd = strtotime($date_full . ' ' . $booked->end_time);
				$bookedTimeSlot[] = [$bookStart, $bookEnd];
			}
		}

		$checkBookedTimecapBusiness = function ($StartTime, $bookedTimeSlot, $findTotalCapacity) {
			if (!empty($findTotalCapacity)) {
				foreach ($findTotalCapacity as $capacity) {
					if ($capacity[0] <= $capacity[1] && $capacity[0] > 1) {
						if (!empty($bookedTimeSlot)) {
							$isBooked = false;
							foreach ($bookedTimeSlot as $booked) {
								if ($StartTime >= $booked[0] && $StartTime < $booked[1]) {
									$isBooked = true;
									break;
								}
							}
							if ($isBooked) {
								return $booked[1];
							}
						}
					} else if ($capacity[0] <= $capacity[1] && $capacity[0] <= 1) {
						if (!empty($bookedTimeSlot)) {
							$isBooked = false;
							foreach ($bookedTimeSlot as $booked) {
								if ($StartTime >= $booked[0] && $StartTime < $booked[1]) {
									$isBooked = true;
									break;
								}
							}
							if ($isBooked) {
								return $booked[1];
							}
						}
					}
				}
			}
			return $StartTime;
		};

		$daily_slots = [];
		$decoded_business_hours = json_decode($get_dats);
		if ($decoded_business_hours && (is_array($decoded_business_hours) || is_object($decoded_business_hours))) {
			if ($serviceDuration_Type === "minute" || $serviceDuration_Type === "hour") {
				foreach ($decoded_business_hours as $innerKey => $innerValue) {
					if ($innerKey === ($date_get_day === 0 ? 6 : $date_get_day - 1)) {
						foreach ($innerValue as $dayKey => $dayValue) {
							if ($dayKey === 'breaks' || self::is_day_off_value($dayValue)) {
								continue;
							}
							$StartTime   = strtotime($date_full . ' ' . $dayValue[0]);
							$EndTime     = strtotime($date_full . ' ' . $dayValue[1]);
							$AddDuration = $service_duration * 60;

							if (empty($innerValue->breaks)) {
								while ($StartTime < $EndTime) {
									if ($StartTime < $EndTime) {
										if (!empty($bookedTimeSlot) && !empty($findTotalCapacity)) {
											$isBooked = false;
											foreach ($bookedTimeSlot as $booked) {
												if ($StartTime >= $booked[0] && $StartTime < $booked[1]) {
													$isBooked = true;
													break;
												}
											}
											if (!$isBooked) {
												$daily_slots[] = [date_i18n('h:i A', $StartTime), date_i18n('h:i A', $StartTime + $AddDuration)];
												$StartTime += $AddDuration;
												$StartTime = $checkBookedTimecapBusiness($StartTime, $bookedTimeSlot, $findTotalCapacity);
											} else {
												$StartTime = $booked[1];
												$StartTime = $checkBookedTimecapBusiness($StartTime, $bookedTimeSlot, $findTotalCapacity);
											}
										} else {
											$daily_slots[] = [date_i18n($get_time_format, $StartTime), date_i18n($get_time_format, $StartTime + $AddDuration)];
											$StartTime += $AddDuration;
											if (!empty($bookedTimeSlot) && !empty($findTotalCapacity)) {
												$StartTime = $checkBookedTimecapBusiness($StartTime, $bookedTimeSlot, $findTotalCapacity);
											}
										}
									}
								}
							}
						}
					}
				}
			} else if ($serviceDuration_Type === "day" || $serviceDuration_Type === "week" || $serviceDuration_Type === "monthly") {
				foreach ($decoded_business_hours as $innerKey => $innerValue) {
					if ($innerKey === ($date_get_day === 0 ? 6 : $date_get_day - 1)) {
						foreach ($innerValue as $dayKey => $dayValue) {
							if ($dayKey === 'breaks' || self::is_day_off_value($dayValue)) {
								continue;
							}
							if (!empty($all_booked_slots)) {
								$has_booked = false;
								foreach ($all_booked_slots as $b) {
									$b_start = isset($b->picked_date) ? $b->picked_date : $date_full;
									$b_end = isset($b->picked_date_end) && !empty($b->picked_date_end) ? $b->picked_date_end : $b_start;
									if ($date_full >= $b_start && $date_full <= $b_end) {
										$has_booked = true;
										break;
									}
								}
								if ($has_booked) continue;
							}
							$StartTime   = strtotime($date_full . ' ' . $dayValue[0]);
							$EndTime     = strtotime($date_full . ' ' . $dayValue[1]);
							if ($StartTime < $EndTime) {
								$daily_slots[] = [
									date_i18n($get_time_format, $StartTime),
									date_i18n($get_time_format, $EndTime),
									$date_full,
									$date_full
								];
							}
						}
					}
				}
			}
		}

		return $daily_slots;
	}
}
