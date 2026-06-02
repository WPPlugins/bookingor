(() => {
    function r(e) {
        return (r = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (e) {
            return typeof e
        } : function (e) {
            return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
        })(e)
    }

    function m(e, t, a) {
        return i = (e => {
            if ("object" != r(e) || !e) return e;
            var t = e[Symbol.toPrimitive];
            if (void 0 === t) return String(e);
            if ("object" != r(t = t.call(e, "string"))) return t;
            throw new TypeError("@@toPrimitive must return a primitive value.")
        })(t), (t = "symbol" == r(i) ? i : i + "") in e ? Object.defineProperty(e, t, {
            value: a,
            enumerable: !0,
            configurable: !0,
            writable: !0
        }) : e[t] = a, e;
        var i
    }

    function f(e, t) {
        return (e => {
            if (Array.isArray(e)) return e
        })(e) || ((e, t) => {
            var a = null == e ? null : "undefined" != typeof Symbol && e[Symbol.iterator] || e["@@iterator"];
            if (null != a) {
                var i, r, n, s, d = [],
                    o = !0,
                    c = !1;
                try {
                    if (n = (a = a.call(e)).next, 0 === t) {
                        if (Object(a) !== a) return;
                        o = !1
                    } else
                        for (; !(o = (i = n.call(a)).done) && (d.push(i.value), d.length !== t); o = !0);
                } catch (e) {
                    c = !0, r = e
                } finally {
                    try {
                        if (!o && null != a.return && (s = a.return(), Object(s) !== s)) return
                    } finally {
                        if (c) throw r
                    }
                }
                return d
            }
        })(e, t) || ((e, t) => {
            var a;
            if (e) return "string" == typeof e ? i(e, t) : "Map" === (a = "Object" === (a = {}.toString.call(e).slice(8, -1)) && e.constructor ? e.constructor.name : a) || "Set" === a ? Array.from(e) : "Arguments" === a || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(a) ? i(e, t) : void 0
        })(e, t) || (() => {
            throw new TypeError("Invalid attempt to destructure non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method.")
        })()
    }

    function i(e, t) {
        (null == t || t > e.length) && (t = e.length);
        for (var a = 0, i = Array(t); a < t; a++) i[a] = e[a];
        return i
    }
    var n;
    (n = jQuery)(document).ready(function (c) {
        (c = jQuery.noConflict())(".bookingor-required-license").find("textarea").attr("disabled", !0), c(".bookingor-required-license").find("input").attr("disabled", !0), c(".bookingor-required-license").find("select").attr("disabled", !0), c(".bookingor-required-license").find("div").attr("disabled", !0), c(".bookingor-required-license").find("div").css("pointer-events", "none"), c(".bookingor-required-license").append('<div class="bookingor-d-flex justify-content-between"> <div>Upgrade to see options</div> <a class="bookingor-btn bookingor-btn-primary btn-sm" href="https://bookingor.com/pricing" target="_blank">Upgrade Now</a></div>'), c(".bookingor-back-icons").css("width", "22px"), c(window).on("load", function () {
            c("#bp-add-services").removeClass("bookingor-d-none"), c("#bp-update-services").removeClass("bookingor-d-none")
        }), c(".select2-search__field").addClass("form-control"), c(".capacity-add").hide(), c("#services-deposit-fixed").hide(), c(".start-end").hide(), c(".added-break").hide(), c(".sun").addClass("off_sunday"), c(".off_sunday").attr("checked", !1);
        var a = 0,
            i = !1;

        function t() {
            c(".time").timepicker({
                timeFormat: "h:i A",
                step: 15,
                showDuration: !0,
                scrollDefault: "now"
            }), c(".day-start, .break-start").on("changeTime", function (e) {
                e.preventDefault();
                var t, a, e = c(this).val();
                c(this).parent().next().next().children().timepicker({
                    timeFormat: "h:i A",
                    step: 15,
                    minTime: e,
                    showDuration: !0,
                    scrollDefault: "now"
                }), c(this).val().match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/) || c(this).attr("data-time", e), c(this).attr("value", (a = (e = f(c(this).val().split(" "), 2))[0], e = e[1], t = (a = f(a.split(":"), 2))[0], a = a[1], "12" === t && (t = "00"), "PM" === e && (t = parseInt(t, 10) + 12), "".concat(t, ":").concat(a)))
            }), c(".time").on("blur", function (e) {
                e.preventDefault(), c(this).val().match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/) ? c(this).css("background", "transparent") : (e = c(this).attr("data-time"), c(this).val(e))
            }), c(".day-end, .break-end").on("changeTime", function () {
                var e, t, a;
                c(this).val().match(/^((1[0-2]|0?[0-9]):[0-5]?[0-9]\s([ap][m])|((2[0-3]|[0-1]?[0-9]):[0-5][0-9]))$/) || c(this).attr("data-time", c(this).val()), c(this).attr("value", (a = (e = f(c(this).val().split(" "), 2))[0], e = e[1], t = (a = f(a.split(":"), 2))[0], a = a[1], "12" === t && (t = "00"), "PM" === e && (t = parseInt(t, 10) + 12), "".concat(t, ":").concat(a)))
            }), c("#week-start").timepicker({
                step: 15
            }), c("#week-end").timepicker({
                step: 15,
                showDuration: !0
            }), c("#break-start").timepicker({
                step: 15
            }), c("#break-end").timepicker({
                step: 15
            })
        }

        function r() {
            c(".minutes-show").clockTimePicker({
                duration: !0,
                minimum: "0:00",
                maximum: "0:60",
                precision: 5,
                onAdjust: function (e, t) {}
            }), c(".precisionTime5").clockTimePicker({
                duration: !0,
                minimum: "0:00",
                maximum: "48:00",
                precision: 5,
                onAdjust: function (e, t) {}
            })
        }

        function n() {
            "hidden" === c(".upload").css("visibility") ? (c(".upload").css({
                visibility: "visible"
            }), i && c("#cancel-btn").css("visibility", "visible")) : (c(".upload").css({
                visibility: "hidden"
            }), c("#cancel-btn").css("visibility", "hidden"))
        }

        function e(e) {
            e.preventDefault(), this.checked ? (n(), c(this).parent().next().text("ON")) : (n(), c(this).parent().next().text("OFF"))
        }

        function s(e) {
            e.preventDefault(), c("#TimeSlot-ON").is(":checked"), c("#TimeSlot-ON"), this.checked ? (c("#TimeSlot-ON").is(":checked"), c(this).parent().next().text("ON"), c(this).val("1"), c(this).attr("checked", "checked"), c(this).parent().parent().parent().next().children().hide(), c(".start-end").show()) : this.time_increment || (c(this).is(":checked"), c(this).parent().next().text("OFF"), c(this).parent().parent().parent().next().children().show(), c(this).val("0"), c(".start-end").hide())
        }

        function d(e) {
            c(this).parent().parent().remove()
        }

        function o(e) {
            var t = c(this);
            e.preventDefault(), custom_uploader = wp.media({
                title: "Insert Image or Icon",
                library: {
                    type: "image"
                },
                button: {
                    text: "Use this image"
                },
                multiple: !1
            }).on("select", function () {
                var e = custom_uploader.state().get("selection").first().toJSON();
                t.parent().parent().children().children().attr("src", e.url)
            }).open()
        }
        1 === c("#repeat-services").val() ? c(".add-repeat").show() : c(".add-repeat").hide(), "0" === c("#repeat-services").val() ? (c("#repeat-services").removeAttr("checked", "checked"), c(".add-repeat").hide()) : "1" === c("#repeat-services").val() && (c("#repeat-services").parent().next().text("Yes"), c("#repeat-services").attr("checked", !0), c("#repeat-services").parent().parent().parent().parent().find(".add-repeat").show()), "0" === c("#zoom-services").val() ? (c("#zoom-services").removeAttr("checked", "checked"), c(".add-repeat").hide()) : "1" === c("#zoom-services").val() && (c("#zoom-services").parent().next().text("Yes"), c("#zoom-services").attr("checked", !0), c("#zoom-services").parent().parent().parent().parent().find(".add-repeat").show()), c("#select-employees-in-service").select2({
            tags: !0,
            theme: "classic",
            placeholder: "Select Employee"
        }), c(".bookingor .slt2-subcategory").select2({
            tags: !0,
            theme: "classic",
            placeholder: "Select Subcategory"
        }), c("#service-get-location, #service-get-location-update").select2({
            tags: !0,
            theme: "classic",
            placeholder: "Select Location"
        }), c(".on-days").each(function () {
            "1" === c(this).val() ? (c(this).attr("checked", !1), c(this).parent().parent().next().children().text("OFF"), c(this).parent().parent().parent().prev().children().toggleClass("add-dayss"), c(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", !0)) : (c(this).val(0), c(this).attr("checked", !0), c(this).parent().parent().next().children().text("Available"), c(this).parent().parent().parent().prev().children().removeClass("add-dayss"), c(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", !1))
        }), h = c("#TimeSlot-ON"), "1" === c("#TimeSlot-ON").val() ? (c(".start-end").show(), c("#TimeSlot-ON").parent().next().text("ON"), c(h).attr("checked", "checked")) : "0" === c("#TimeSlot-ON").val() && (c(".start-end").hide(), c("#TimeSlot-ON").parent().next().text("OFF"), c(h).removeAttr("checked", "checked")), c("#slot-change").attr("data-slot-change"), c(".get-durations").on("change", function (e) {
            var t = c(this).parent().parent().parent().parent().next().children().children().find("option:selected").text(),
                a = c(this).val(),
                a = (a.split(":"), '<label class="tx-togle" for="category-name"> Time slot length ' + a + " " + t + " Same as  Service Duration</label>");
            c("#get_duration").html(a)
        }), "1" === c("#deposit-services").val() ? (c("#deposit-add").show(), c("#deposit-services").attr("checked", !0), c("#deposit-services").parent().next().text("ON")) : (c("#deposit-add").hide(), c("#deposit-services").attr("checked", !1), c("#deposit-services").parent().next().text("OFF")), "1" === c("#capacity-services").val() ? (c("#capacity-edit").show(), c("#capacity-services").attr("checked", !0), c("#capacity-services").parent().next().text("ON")) : (c("#capacity-edit").hide(), c("#capacity-services").attr("checked", !1), c("#capacity-services").parent().next().text("OFF")), c("#service-tier-all-3").hide(), c(".first-tier").find("input, select, textarea").attr("disabled", "disabled"), "" === (h = c("#service_icon_update").attr("src")) ? (u = c(".del-icon").attr("data-src"), c("#service_icon_update").attr("src", u)) : new wp.media.model.Attachment.get(h).fetch({
            success: function (e) {
                _.contains(["png", "jpg", "gif", "jpeg"], e.get("subtype")) && c("#service_icon_update").attr("src", e.attributes.url)
            }
        }), c(".remove-break").on("click", d), c("#service-tier-all-3").hide(), c(".first-tier").find("input, select, textarea").attr("disabled", "disabled");
        var l = c("#service-max-capacity"),
            p = c(".services-group-person-after"),
            u = c(".disable-last-opt"),
            h = (c(".group-person-ending-check").on("change", function () {
                var e = parseInt(c(this).val()),
                    t = parseInt(l.val());
                console.log(e), 2 < e && e <= t && (t = c("<div></div>"), e = c("<input/>", {
                    type: "text",
                    value: e
                }), t.append(e), c("#add-more-person-group").last().append('<div class="person-cost-add">\n                            <div class="row bookingor-g-3">\n                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-12 bookingor-col-xl-3">\n                                <label class="above-label pd-b-1">From</label>\n                                <select class="form-control required" name="service_group_person_before" id="service-group-person-before">\n                                  <option value="2">2</option>\n                                </select>\n                              </div>\n                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-12 bookingor-col-xl-3">\n                                <label class="above-label pd-b-1">To</label>\n                                <select class="form-control required services-group-person-after group-person-ending-check" name="service_group_person_after" id="service-group-person-after">\n                                  <option value="1">1</option>\n                                  <option value="2">2</option>\n                                </select>\n                              </div>\n                              <div class="bookingor-col-12 bookingor-col-sm-12 bookingor-col-md-8 bookingor-col-lg-12 bookingor-col-xl-4 align-self-end">\n                                <div class="input-group flex-nowrap">\n                                  <span class="input-group-text" id="basic-addon1"><?php echo esc_html(get_option("bookingor_settings_currency_symbol")); ?></span>\n                                  <input type="number" step="0.00" name="service_cost" id="services-cost" class="form-control" placeholder="00.00" />\n                                </div>\n                              </div>\n                            </div>\n                          </div>'))
            }), u.on("change", function () {
                var e = parseInt(c(this).val(), 10);
                if (!isNaN(e)) {
                    var t = c(this).parent().parent().parent().next().children().children().children().eq(1);
                    t.empty();
                    for (var a = 1; a <= e; a++) t.empty(), t.append(c("<option></option>").val(a + 1).text(a + 1));
                    t.hasClass("disable-last-opt") && t.find("option:last").prop("disabled", !0)
                }
            }), l.on("change", function () {
                var e = parseInt(l.val());
                if (2 < e) {
                    p.empty();
                    for (var t = 1; t <= 2; t++) p.append(c("<option></option>").val(t).text(t));
                    for (var a = 3; a <= e; a++) p.append(c("<option></option>").val(a).text(a));
                    var i = c(".disable-last-opt").find("option:last");
                    c(p).hasClass("disable-last-opt") && c(i).prop("disabled", !0)
                }
            }), c(".btn-extra-close").on("click", function (e) {
                e.preventDefault(), c(this).parent().parent().remove()
            }), window.location.hash);

        function v(e, t, a, i) {
            e.on("mouseenter", function () {
                i && e.css("border", "1px solid"), t.show(), a.hide()
            }).on("mouseleave", function () {
                i && e.css("border", "1px #c5c6c9 solid")
            })
        }
        h && c('.nav-pills a[href="' + h + '"]').tab("show"), c(window).on("hashchange", function (e) {
            e.preventDefault();
            e = window.location.hash;
            e && c('.nav-pills a[href="' + e + '"]').tab("show")
        }), c('a[data-bs-toggle="pill"]').on("shown.bs.tab", function (e) {
            history.replaceState && history.replaceState(null, null, e.target.hash)
        }), c(".service-time-slot-helper").hide(), v(c("#service-name-input"), c(".title-helper"), c(".description-helper"), !0), v(c("#service-description-input"), c(".description-helper"), c(".title-helper"), !0), v(c("#services-cost"), c(".service-cost-helper"), c(".service-tax-helper, .service-deposit-helper, .service-duration-helper"), !0), v(c("#services-tax"), c(".service-tax-helper"), c(".service-cost-helper, .service-deposit-helper, .service-capacity-helper, .service-duration-helper "), !0), v(c(".service-capacity-toggle"), c(".service-capacity-helper"), c(".service-tax-helper, .service-deposit-helper, .service-duration-helper"), !1), v(c(".service-deposit-toggle"), c(".service-deposit-helper"), c(".service-cost-helper, .service-tax-helper, .service-duration-helper, .service-duration-helper"), !1), v(c("#helper-duration"), c(".service-duration-helper"), c(".service-buffer-helper, .service-time-slot-helper, .service-tax-helper, .service-cost-helper, .service-capacity-helper, .service-tax-helper, .service-deposit-helper"), !1), v(c("#time-slot-helper"), c(".service-time-slot-helper"), c(".service-duration-helper, .service-buffer-helper, .service-tax-helper, .service-cost-helper, .service-capacity-helper, .service-tax-helper, .service-deposit-helper"), !1), v(c("#buffer-helper"), c(".service-buffer-helper"), c(".service-duration-helper, .service-tax-helper, .service-cost-helper, .service-capacity-helper, .service-tax-helper, .service-deposit-helper, .service-time-slot-helper"), !1), c("#bp-add-services").on("submit", function (e) {
            e.preventDefault();
            var s = [];
            c(".week-days").each(function (e) {
                var t = c(this).attr("data-day"),
                    a = String(c(this).data("day")),
                    t = (s[t] = null, c(this).next().children().children().children().is(":checked") ? 0 : 1),
                    i = c(this).find(".day-start").val(),
                    r = c(this).find(".day-end").val(),
                    n = [];
                t ? s.push(m({}, a, t)) : (c(this).find(".add-break").each(function () {
                    var e = c(this).find(".break-start").val(),
                        t = c(this).find(".break-end").val();
                    "" !== e && "" !== t && n.push([e, t])
                }), s.push(m(m({}, a, [i, r]), "breaks", n))), c(this).find(".bookingor-flex").each(function () {
                    c(this).find("input")
                })
            });
            var n, a, i, r, t, d, e = Object.fromEntries(new FormData(e.target).entries()),
                o = (e.action = "bp_add_service", e.weekly_schedule = JSON.stringify(s), n = [], c(".extra-insert > .extra-st").each(function () {
                    var e = c(this).find("input[name='extra[add][duration]']").val(),
                        t = ("" != c(this).find("select[name='extra[add][duration_type]']") ? "extra-hour" === c(this).find("select[name='extra[add][duration_type]']").val() ? e = 60 * +(t = e.split(":"))[0] + +t[1] : "extra-day" === c(this).find("select[name='extra[add][duration_type]']").val() ? e = 24 * e * 60 : "extra-week" === c(this).find("select[name='extra[add][duration_type]']").val() && (e = 7 * e * 24 * 60) : e = 0, c(this).find("[name='extra[add][name]']").val()),
                        a = c(this).find("[name='extra[add][cost]']").val(),
                        i = c(this).find("[name='extra[add][max_qty]']").val(),
                        r = (c(this).find("[name='extra[add][duration]']").each(function () {}), c(this).find("[name='extra[add][duration_type]']").val());
                    n.push({
                        extra_name: t,
                        extra_price: a,
                        extra_qty: i,
                        extra_durations: e,
                        extra_duration_type: r
                    })
                }), console.log(n), e.extra_all_added = n, c("#select-employees-in-service").val(), r = [], c("#select-employees-in-service option:selected").each(function (e) {
                    var t = c(this).val(),
                        a = c(this).attr("data-staff-id");
                    t.split(","), r.push({
                        service_staff_get_id: a,
                        service_subcate_name: t
                    })
                }), e.assign_staff_in_service = r, a = [], c("#service-get-location option:selected").each(function (e) {
                    var t = c(this).attr("data-location-id");
                    a.push({
                        service_location_get_id: t
                    })
                }), e.service_assign_location = a, c("#service-get-subcategory").val(), i = [], c("#service-get-subcategory option:selected").each(function (e) {
                    var t = c(this).val(),
                        a = c(this).attr("data-id");
                    t.split(","), i.push({
                        service_subscate_id: a,
                        service_subcate_name: t
                    })
                }), e.service_get_subcategory_id = i, c(".just-duration").on("click", function () {
                    var e = c("input[name='service_duration']").val(),
                        t = c(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val(),
                        a = (c("input[name='package[basic][tier_duration]").val(), c("input[name='package[standard][tier_duration]").val(), null);
                    return "" != e ? e = a : "" !== e && ("" !== t ? a = t : "" !== tier_basic_duration ? tier_basic_duration = a : a = 0), a
                }), o = c("input[name='service_duration']").val(), "minute" === c("select[name='duration_type']").val() ? e.service_duration_js = o : "hour" === c("select[name='duration_type']").val() || "day-slots" === c("select[name='duration_type']").val() || "week-slots" === c("select[name='duration_type']").val() || "month-slots" === c("select[name='duration_type']").val() ? (o = 60 * +(o = o.split(":"))[0] + +o[1], e.service_duration_js = o) : "day" === c("select[name='duration_type']").val() ? (t = c("input[name='service_duration_count']").val(), e.service_duration_js = 24 * t * 60, e.service_duration_count = t) : "week" === c("select[name='duration_type']").val() ? (t = c("input[name='service_duration_count']").val(), e.service_duration_js = 7 * t * 24 * 60, e.service_duration_count = t) : "month" === c("select[name='duration_type']").val() && (t = c("input[name='service_duration_count']").val(), e.service_duration_js = 30 * t * 24 * 60, e.service_duration_count = t), c(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val());
            "" != c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']") ? "extra-time" === c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() ? (d = 60 * +(t = o.split(":"))[0] + +t[1], e.extra_duration = d) : "extra-day" === c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() ? e.extra_duration = 24 * o * 60 : "extra-week" === c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() && (e.extra_duration = 7 * o * 24 * 60) : o = 0, e.nonce = TCN_BIND.nonce, c.post({
                url: TCN_BIND.GET_URL,
                data: e,
                dataType: "json",
                success: function (e) {
                    "success" === e.status ? (c.toast({
                        text: e.message,
                        icon: "success",
                        position: "bottom-right"
                    }), location.replace("./admin.php?page=bookingor-services")) : c.toast({
                        text: e.message,
                        icon: "error",
                        position: "bottom-right"
                    })
                }
            })
        }), c("#bp-update-services").on("submit", function (e) {
            e.preventDefault();
            var s = [];
            c(".service-week-day").each(function (e) {
                var t = c(this).attr("data-day"),
                    a = String(c(this).data("day")),
                    t = (s[t] = null, c(this).next().children().children().children().is(":checked") ? 0 : 1),
                    i = c(this).find(".day-start").val(),
                    r = c(this).find(".day-end").val(),
                    n = [];
                t ? s.push(m({}, a, t)) : (c(this).find(".add-break").each(function () {
                    var e = c(this).find(".break-start").val(),
                        t = c(this).find(".break-end").val();
                    "" !== e && "" !== t && n.push([e, t])
                }), s.push(m(m({}, a, [i, r]), "breaks", n))), c(this).find(".bookingor-flex").each(function () {
                    c(this).find("input")
                })
            });
            var n, a, i, r, t, e = Object.fromEntries(new FormData(e.target).entries()),
                d = (e.action = "bp_service_update", e.weekly_schedule = JSON.stringify(s), n = [], c(".extra-insert > .extra-st").each(function () {
                    var e = c(this).find("input[name='extra[add][duration]']").val(),
                        t = ("" != c(this).find("select[name='extra[add][duration_type]']") ? "extra-minute" !== c(this).find("select[name='extra[add][duration_type]']").val() && "extra-hour" !== c(this).find("select[name='extra[add][duration_type]']").val() && ("extra-day" === c(this).find("select[name='extra[add][duration_type]']").val() ? e = 24 * e * 60 : "extra-week" === c(this).find("select[name='extra[add][duration_type]']").val() && (e = 7 * e * 24 * 60)) : e = 0, c(this).find("[name='extra[add][name]']").val()),
                        a = c(this).find("[name='extra[add][cost]']").val(),
                        i = c(this).find("[name='extra[add][max_qty]']").val(),
                        r = (c(this).find("[name='extra[add][duration]']").each(function () {}), c(this).find("[name='extra[add][duration_type]']").val());
                    n.push({
                        extra_name: t,
                        extra_price: a,
                        extra_qty: i,
                        extra_durations: e,
                        extra_duration_type: r
                    })
                }), e.extra_all_added = n, c("#select-employees-in-service").val(), r = [], c("#select-employees-in-service option:selected").each(function (e) {
                    var t = c(this).val(),
                        a = c(this).attr("data-staff-id");
                    t.split(","), r.push({
                        service_staff_get_id: a,
                        service_staff_name: t
                    })
                }), e.assign_staff_in_service = r, a = [], c("#service-get-location-update option:selected").each(function (e) {
                    var t = c(this).attr("data-location-id");
                    a.push({
                        service_location_get_id: t
                    })
                }), e.service_assign_location_updated = a, c("#service-get-subcategory").val(), i = [], c("#service-get-subcategory option:selected").each(function (e) {
                    var t = c(this).val(),
                        a = c(this).attr("data-id");
                    t.split(","), i.push({
                        service_subscate_id: a,
                        service_subcate_name: t
                    })
                }), e.service_get_subcategory_id = i, c(".just-duration").on("click", function () {
                    var e = c("input[name='service_duration']").val(),
                        t = c(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val(),
                        a = (c("input[name='package[basic][tier_duration]").val(), c("input[name='package[standard][tier_duration]").val(), null);
                    return "" != e ? e = a : "" !== e && ("" !== t ? a = t : "" !== tier_basic_duration ? tier_basic_duration = a : a = 0), a
                }), c("input[name='service_duration']").val()),
                o = c(".extra-insert > .extra-st").find("input[name='extra[add][duration]']").val();
            "minute" === c("select[name='duration_type']").val() ? e.service_duration_js = d : "hour" === c("select[name='duration_type']").val() || "day-slots" === c("select[name='duration_type']").val() || "week-slots" === c("select[name='duration_type']").val() || "month-slots" === c("select[name='duration_type']").val() ? (d = 60 * +(d = d.split(":"))[0] + +d[1], e.service_duration_js = d) : "day" === c("select[name='duration_type']").val() ? (t = c("input[name='service_duration_count']").val(), e.service_duration_js = 24 * t * 60, e.service_duration_count = t) : "week" === c("select[name='duration_type']").val() ? (t = c("input[name='service_duration_count']").val(), e.service_duration_js = 7 * t * 24 * 60, e.service_duration_count = t) : "month" === c("select[name='duration_type']").val() && (t = c("input[name='service_duration_count']").val(), e.service_duration_js = 30 * t * 24 * 60, e.service_duration_count = t), "" != c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']") ? "extra-time" === c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() ? (t = 60 * +(d = o.split(":"))[0] + +d[1], e.extra_duration = t) : "extra-day" === c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() ? e.extra_duration = 24 * o * 60 : "extra-week" === c(".extra-insert > .extra-st").find("select[name='extra[add][duration_type]']").val() && (e.extra_duration = 7 * o * 24 * 60) : o = 0, e.nonce = TCN_BIND.nonce, c.post({
                url: TCN_BIND.GET_URL,
                data: e,
                dataType: "json",
                success: function (e) {
                    "success" === e.status ? (c.toast({
                        text: e.message,
                        icon: "success",
                        position: "bottom-right"
                    }), location.replace("./admin.php?page=bookingor-services")) : c.toast({
                        text: e.message,
                        icon: "error",
                        position: "bottom-right"
                    })
                }
            })
        }), c(".bp-staff_update").on("click", function (e) {
            c(this).attr("data-id")
        }), c("#one-time-book").on("change", function (e) {
            e.preventDefault(), this.checked ? (c(this).parent().next().text("ON"), c(this).val("1")) : (c(this).parent().next().text("OFF"), c(this).val("0"))
        }), c("#repeat-services").on("change", function (e) {
            e.preventDefault(), this.checked ? (c(this).parent().next().text("YES"), c(this).val("1")) : (c(this).parent().next().text("NO"), c(this).val("0"))
        }), c(".remove-specials").on("click", function (e) {
            c(this).parent().parent().parent().parent().parent().parent().remove()
        }), c("#deposit-services").on("change", function (e) {
            e.preventDefault(), this.checked ? (c("#deposit-add").show(), c(this).parent().next().text("ON"), c(this).val("1")) : (c("#deposit-add").hide(), c(this).parent().next().text("OFF"), c(this).val("0"))
        }), c("#zoom-services").on("change", function (e) {
            e.preventDefault(), this.checked ? (c("#zoom-services").show(), c(this).parent().next().text("ON"), c(this).val("1")) : (c("#zoom-services").hide(), c(this).parent().next().text("OFF"), c(this).val("0"))
        }), c("#capacity-services").on("change", function (e) {
            e.preventDefault(), this.checked ? (c(".capacity-add").show(), c(this).parent().next().text("Group Capacity"), c(this).val("1")) : (c(".capacity-add").hide(), c(this).parent().next().text("Single"), c(this).val("0"))
        }), c(".change-duration").on("change", function (e) {
            "minute" === c(this).val() ? (c(".add-duration-type").empty(), c(".add-duration").empty(), c(".add-duration-count").empty(), c(".add-duration").append('<input type="number" class="form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="service_duration" value="00:00" placeholder="00:00" >')) : "hour" === c(this).val() ? (c(".add-duration-type").empty(), c(".add-duration").empty(), c(".add-duration-count").empty(), c(".add-duration").append('<input class="get-duration  just-duration precisionTime5 form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="service_duration" value="00:00" placeholder="00:00" >')) : "day" === c(this).val() ? (c(".add-duration-type").empty(), c(".add-duration").empty(), c(".add-duration-count").empty(), c(".add-duration").append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="service_duration_count" placeholder="1-31"  min="1" max="31" value="" > ')) : "week" === c(this).val() ? (c(".add-duration").empty(), c(".add-duration-type").empty(), c(".add-duration-count").empty(), c(".add-duration").append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="service_duration_count" placeholder="1-4" min="1" max="4"  value=""> ')) : "monthly" === c(this).val() ? (c(".add-duration").empty(), c(".add-duration-type").empty(), c(".add-duration-count").empty(), c(".add-duration").append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="service_duration_count" placeholder="1-12" min="1" max="12"  value=""> ')) : "day-slots" !== c(this).val() && "week-slots" !== c(this).val() && "monthly-slots" !== c(this).val() || (e.preventDefault(), c(".add-duration").empty(), c(".add-duration-count").empty(), c(".add-duration-count").append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="service_duration_count" placeholder="1-31"  min="1" max="31" value="" > '), c(".add-duration-type").empty(), c(".add-duration-type").append('\n    <input class="get-duration  just-duration precisionTime5 form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="service_duration" value="00:00" placeholder="00:00" >\n          ')), "extra-minute" === c(this).val() && (c(".extra-add-duration").empty(), c(this).parent().parent().prev().children().children().children().empty(), c(".extra-add-duration").append(' <input type"number" class="form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">')), "extra-hour" === c(this).val() && (c(".extra-add-duration").empty(), c(this).parent().parent().prev().children().children().children().empty(), c(".extra-add-duration").append(' <input class="get-duration  just-duration precisionTime5 form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">')), "extra-day" === c(this).val() && (c(".extra-add-duration").empty(), c(this).parent().parent().prev().children().children().children().empty(), e.preventDefault(), c(".extra-add-duration").append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="extra[add][duration]" placeholder="1-31"  min="1" max="31" value="" > '), c(".price-tab-info").text("Add numbers of Days")), "extra-week" === c(this).val() && (c(this).parent().parent().prev().children().children().children().empty(), c(".extra-add-duration").empty(), e.preventDefault(), c(".extra-add-duration").append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="extra[add][duration]" placeholder="1-4" min="1" max="4"  value=""> ')), "day-basic" === c(this).val() && (c(".tier-basic-duration").empty(), c(".tier-basic-duration").append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="package[basic][tier_duration]" placeholder="1-31"  min="1" max="31" value="" > ')), "day-std" === c(this).val() && (c(".tier-std-duration").empty(), c(".tier-std-duration").append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="package[standard][tier_duration]" placeholder="1-31"  min="1" max="31" value="" > ')), "day-prm" === c(this).val() ? (c(".tier-prm-duration").empty(), c(".tier-prm-duration").append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="package[premium][tier_duration]" placeholder="1-31"  min="1" max="31" value="" > ')) : "week-basic" === c(this).val() ? (c(".tier-basic-duration").empty(), c(".tier-basic-duration").append('<input type="number" id="add-duration-week" class="get-duration week form-control tier-basic-weeks" name="package[basic][tier_duration]" placeholder="1-4" min="1" max="4"  value=""> ')) : "week-std" === c(this).val() ? (c(".tier-std-duration").empty(), c(".tier-std-duration").append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="package[standard][tier_duration]" placeholder="1-4" min="1" max="4"  value=""> ')) : "week-prm" === c(this).val() ? (c(".tier-prm-duration").empty(), c(".tier-prm-duration").append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="package[premium][tier_duration]" placeholder="1-4" min="1" max="4"  value=""> ')) : "time-basic" === c(this).val() ? (c(".tier-basic-duration").empty(), c(".tier-basic-duration").append(' <input class="get-duration  precisionTime5 form-control align-self-start" name="package[basic][tier_duration]" id="new_Day add-duration-h-m" type="text" value="00:00" /><span class="info-detail pd-b-1"</span>')) : "time-std" === c(this).val() ? (c(".tier-std-duration").empty(), c(".tier-std-duration").append(' <input class="get-duration  precisionTime5 form-control align-self-start" name="package[standard][tier_duration]" id="new_Day add-duration-h-m" type="text" value="00:00" /><span class="info-detail pd-b-1"</span>')) : "time-prm" === c(this).val() ? (c(".tier-prm-duration").empty(), c(".tier-prm-duration").append(' <input class="get-duration  precisionTime5 form-control align-self-start" name="package[premium][tier_duration]" id="new_Day add-duration-h-m" type="text" value="00:00" /><span class="info-detail pd-b-1"</span>')) : c(".price-tab-info").text("Add time in minutes or hours"), c("#get_duration").empty(), c(r)
        }), c("#paste-duration").val(r), c(r), c("#add-service-icon-toggle").on("change", e), c("#update-service-icon-toggle").on("change", e), c("#TimeSlot-ON").on("change", s), c("#TimeSlot-ON").on("change", s), c("#package-active").on("change", function (e) {
            e.preventDefault(), this.checked ? (c(".service-single-price").find("input,select").attr("disabled", "disabled"), c(".first-tier").find("input, select, textarea").removeAttr("disabled", "disabled"), c("#service-tier-all-3").show(), c(this).parent().next().text("ON"), c(this).val("1")) : (c(".service-single-price").find("input,select").removeAttr("disabled", "disabled"), c(".first-tier").find("input, select").attr("disabled", "disabled"), c("#service-tier-all-3").hide(), c(this).parent().next().text("OFF"), c(this).val("0"))
        }), c("#service-deposit-type").on("change", function () {
            ("percentage" === c(this).val() ? (console.log("percentage"), c("#services-deposit-percentage").show(), c("#services-deposit-fixed")) : (c("#services-deposit-fixed").show(), c("#services-deposit-percentage"))).hide(), c("#services-deposit-fixed").on("input", function () {
                parseFloat(c("#services-cost").val()) < parseFloat(c(this).value) && c(this).val(c("#services-cost").val())
            }), c("#services-deposit-percentage").on("input", function () {
                100 < c(this).val() && c(this).val(100)
            })
        }), c("#repeat-services").on("change", function () {
            "0" === c(this).val() ? (c(this).attr("checked", !1), c(".add-repeat").hide()) : (c(this).attr("checked", !0), c(this).parent().parent().parent().parent().find(".add-repeat").show())
        }), c(".off_sunday").on("click", function () {
            this.checked ? (c(this).parent().parent().parent().prev().children().removeClass("off_sunday"), c(this).attr("checked", !0)) : c(this).attr("checked", !1)
        }), c(".status").on("click", function () {
            "status" === c(this).attr("name") ? c("input[name='status']").val("0") : c("input[name='status']").val("1")
        }), c(".add-extras").on("click", function (e) {
            e.preventDefault(), c(r);
            var e = c(".adding-extra").html(),
                t = '<div id="extra-' + ++a + '"></div>';
            if (c(".extra-insert").addClass("couint").append(t, e), c(".bp-extra-icons").on("click", o), c("input[name='extra[add][name]']"), c(".change-duration").on("change", function (e) {
                    c(r), e.preventDefault(), "extra-minute" === c(this).val() && (c(this).parent().parent().prev().children().children().empty(), c(this).parent().parent().prev().children().children().append(' <input type="number" class="form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">')), "extra-hour" === c(this).val() && (c(this).parent().parent().prev().children().children().empty(), c(this).parent().parent().prev().children().children().append(' <input class="get-duration  just-duration precisionTime5 form-control align-self-start" id="new_Day add-duration-h-m" type="text" name="extra[add][duration]" value="00:00" placeholder="00:00">')), "extra-day" === c(this).val() && (c(this).parent().parent().prev().children().children().empty(), e.preventDefault(), c(this).parent().parent().prev().children().children().append('<input type="number" id="add-duration-days" class="get-duration days form-control" name="extra[add][duration]" placeholder="1-31"  min="1" max="31" value="" > '), c(".price-tab-info").text("Add numbers of Days")), "extra-week" === c(this).val() && (c(this).parent().parent().prev().children().children().empty(), e.preventDefault(), c(this).parent().parent().prev().children().children().append('<input type="number" id="add-duration-week" class="get-duration week form-control add-weeks" name="extra[add][duration]" placeholder="1-4" min="1" max="4"  value=""> '))
                }), c(".btn-extra-close").on("click", function (e) {
                    e.preventDefault(), c(this).closest(".extra-st").remove()
                }), "" === c(".extra-name").val() && "" === c(".extra-qty").val()) return c(".adm-valid-extra-tabs-txt").text("Extra info is missing"), !1;
            "" !== c(".extra-name").val() && c(".adm-valid-extra-tabs-txt").empty()
        }), c("#file").on("change", function () {
            i = !0;
            var e = this.files[0],
                t = document.createElement("img");
            t.src = "src/img/" + e.name, t.style.maxWidth = "72px", t.style.maxHeight = "77px", c(".uploaded-icon").append(t), c("#cancel-btn").css("visibility", "visible"), c("#upload-btn").attr("disabled", !0), c(this).val("")
        }), c(".removeDay").on("change", function (e) {
            e.preventDefault(), "1" === c(this).val() ? (c(this).attr("checked", !0), c(this).val(0), c(this).parent().parent().next().children().text("Available"), c(this).parent().parent().parent().prev().children().removeClass("add-dayss"), c(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", !1)) : (c(this).attr("checked", !1), c(this).val(1), c(this).parent().parent().next().children().text("OFF"), c(this).parent().parent().parent().prev().children().toggleClass("add-dayss"), c(this).parent().parent().parent().prev().children().children().children().children().children().attr("disabled", !0))
        }), c(".break-time").on("click", function (e) {
            e.preventDefault(), t(), c(".week-start").timepicker({
                step: 15
            }), c(".week-end").timepicker({
                step: 15
            });
            e = c(".added-break").html();
            c(this).parent().parent().next().children().closest(".insert-break").append(e), t(), c(".remove-break").on("click", d)
        }), t()
    }), n("<bookingor class='bookingor bookingor-why-backgrop'></bookingor>").appendTo("body"), n(".shw-bkdrp").on("click", function () {}), n("#bk_add_service_btn").on("click", function (e) {
        var t = parseInt(n(this).attr("data-count"), 10) || 0,
            a = "true" === n(this).attr("data-is-pro");
        4 <= t && !a && (e.preventDefault(), new bootstrap.Modal(document.getElementById("proServiceModal")).show())
    })
})();