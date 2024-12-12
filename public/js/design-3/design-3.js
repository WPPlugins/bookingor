(function ($) {
  'use strict';

  $(document).ready(function ($) {
    var $ = jQuery.noConflict();
    var status_check = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="completed-status"><path fill="none" d="M0 0h24v24H0V0z"></path><path d="M9 16.17L5.53 12.7c-.39-.39-1.02-.39-1.41 0-.39.39-.39 1.02 0 1.41l4.18 4.18c.39.39 1.02.39 1.41 0L20.29 7.71c.39-.39.39-1.02 0-1.41-.39-.39-1.02-.39-1.41 0L9 16.17z"></path></svg>`;
    $("#bookingor-sidebar-steps").children().eq(0).children().find(".bookingor-status-head").addClass("boookingor-status-active-text");
    $("#customer-book").find("#front-customer-comp").addClass("bookingor-d-none");
    $("#customer-book").find(".customer-book-details").css({
      "gridTemplateColumns": "1fr"
    });
    var categoriesCarousel,
      servicesCarousel,
      selectedPickedTime,
      selectedPickedCat,
      selectedPickedService,
      selectedPickedServiceSubHeading,
      selectedPickedPrice,
      selectedPickedEmployee,
      isFoundASuggestion,
      total,
      selectedDay;
    var months = [
      "January",
      "February",
      "March",
      "April",
      "May",
      "June",
      "July",
      "August",
      "September",
      "October",
      "November",
      "December",
    ];
    var isGridView = true;
    var catList = $("#selectListCategory-1 > ul");
    var selectCatItem = catList.find("li:not(.bookingor-full-subcategories)");
    var subcateList = $(".bookingor-subcategory-main");
    var selectSubcatItem = subcateList.children(".bookingor-full-subcategories");
    var extras = $("#selectExtra-2");
    var extraItem = extras.find("li");
    var extraList = $("#selectExtra-2 > ul");
    var locations = $("#select-Location-1");
    var locationItem = locations.find("li");
    var locationList = $("#select-Location-1 > ul");
    var repeats = $("#repeat-book");
    var repeatItem = repeats.attr("data-repeat");
    var servList = $("#selectService-2").children("ul");
    var selectServItem = servList.find("li");
    var employeeList = $("#selectListEmployee-1 > ul");
    var selectEmployeeItem = employeeList.find("li");
    var selectTime = $("#selectPickTime-1 > ul");
    var selectTimeItem = selectTime.find("li");
    var initState = {
      isCalendarCreated: false,
      filtredCritiria: {
        byCategory: "",
        bySubcategory: "",
        byLocation: "",
        byService: "",
        byServiceSearch: "",
        byExtra: "",
        byRepeat: "",
        byStaff: "",
        byTime: "",
        byPrice: {
          minPrice: 0,
          maxPrice: 0,
        },
      },
      categories: {
        selectCatItem,
        filtredItems: [],
        activeItem: null,
      },
      subcategories: {
        selectSubcatItem,
        filtredItems: [],
        activeItem: null,
      },
      services: {
        selectServItem,
        filtredItems: [],
        activeItem: null,
      },
      extra: {
        extraItem,
        filtredItems: [],
        activeItem: null,
      },
      location: {
        locationItem,
        filtredItems: [],
        activeItem: null,
      },
      employee: {
        selectEmployeeItem,
        filteredItems: [],
        activeItem: null
      },
      pickedTime: {
        selectTimeItem,
        filteredItems: [],
        activeItem: null
      },
    };
    var timesList = $("#selectPickTime-1 > ul");
    var selectShopEmployeeList = $("#selectListShopEmployee");
    var popupOverlay = $(".popup-overlay");
    $("#minPrice,#maxPrice").on('change', function () {
      var minPriceRange = parseInt($("#minPrice").val());
      var maxPriceRange = parseInt($("#maxPrice").val());
      if (minPriceRange > maxPriceRange) {
        $('#maxPrice').val(minPriceRange);
      }
      $("#slider-range").slider({
        values: [minPriceRange, maxPriceRange]
      });
    });
    $("#minPrice,#maxPrice").on("paste keyup", function () {
      var minPriceRange = parseInt($("#minPrice").val());
      var maxPriceRange = parseInt($("#maxPrice").val());
      if (minPriceRange === maxPriceRange) {
        maxPriceRange = minPriceRange + 100;
        $("#minPrice").val(minPriceRange);
        $("#maxPrice").val(maxPriceRange);
      }
      $("#slider-range").slider({
        values: [minPriceRange, maxPriceRange]
      });
    });
    $(function () {
      $("#slider-range").slider({
        range: true,
        min: 0,
        max: 500,
        values: [0, 100],
        slide: function (event, ui) {
          if (ui.values[0] === ui.values[1]) {
            return false;
          }
          $("#minPrice").val(ui.values[0]);
          $("#maxPrice").val(ui.values[1]);
        }
      });
      $("#minPrice").val($("#slider-range").slider("values", 0));
      $("#maxPrice").val($("#slider-range").slider("values", 1));
    });

    function getDataSet(element) {
      if ($(element).length) {
        return $(element)[0].dataset;
      }
      return $(element).dataset;
    }

    function substringMatcher(strs) {
      return function findMatches(q, cb) {
        var matches, substrRegex;
        matches = [];
        substrRegex = new RegExp(q, "i");
        $.each(strs, function (i, str) {
          if (substrRegex.test(str)) {
            isFoundASuggestion = true;
            matches.push(str);
          }
        });
        cb(matches);
      };
    }

    function notFoundSuggestion(params) {
      isFoundASuggestion = false;
      $(".tt-dataset").text("No Results Found");
    }

    function removeAllElFromAList(sections = "both") {
      if (sections === "both") {
        let serv_childs = servList[0].children;
        let cat_childs = catList[0].children;
        for (let i = 0; i < serv_childs.length; i++) {
          serv_childs[i].classList.add("bookingor-d-none");
        }
        for (let i = 0; i < cat_childs.length; i++) {
          cat_childs[i].classList.add("bookingor-d-none");
        }
        return;
      }
      if (sections === "categories") {
        let cat_childs = catList[0].children;
        for (let i = 0; i < cat_childs.length; i++) {
          cat_childs[i].classList.add("bookingor-d-none");
        }
        return;
      }
      if (sections === "services") {
        let childs = servList[0].children;
        servList.empty();
        return;
      }
      if (sections === "employee") {
        employeeList.empty();
        return;
      }
      if (sections === "subcategories") {
        subcateList.empty();
        return;
      }
      if (sections === "location") {
        locationList.empty();
        return;
      }
    }

    function appendElToList(el, section = "categories", section2 = "services", section3 = "employee", section4 = "location") {
      if (!el || !section) {
        return;
      }
      var list = catList;
      if (el && section === "services") {
        list = servList;
      }
      var n_list = employeeList;
      if (el && section3 === "employee") {
        n_list = employeeList;
      }
      var e_list = extraList;
      if (el && section2 === "extra") {
        e_list = extraList;
      }
      var e_list = locationList;
      if (el && section4 === "location") {
        e_list = locationList;
      }
      list.append(el);
    }

    function appendToList(sections = "both") {
      if (sections === "categories" || sections === "both") {
        for (
          let index = 0; index < initState.categories.selectCatItem.length; index++
        ) {
          var li = initState.categories.selectCatItem[index];
          appendElToList(li);
        }
      }
      if (
        (sections === "services" || sections === "both") &&
        filter.services &&
        filter.services.length
      ) {
        for (let index = 0; index < filter.services.length; index++) {
          var li = filter.services[index];
          servList.append(li);
        }
      }
      if (
        (sections === "employee" || sections === "both") &&
        filter.employee &&
        filter.employee.length
      ) {
        for (let index = 0; index < filter.employee.length; index++) {
          var li = filter.employee[index];
          employeeList.append(li);
        }
      }
    }

    function addActiveClass(el, section = "categories", ) {
      const {
        categories: {
          selectCatItem
        },
        subcategories: {
          selectSubcatItem
        },
        services: {
          selectServItem
        },
        extra: {
          extraItem
        },
        location: {
          locationItem
        },
        pickedTime: {
          selectTimeItem
        },
        employee: {
          selectEmployeeItem
        },
      } = initState;
      if (section === "subcategories") {
        return;
      }
      if (section === "categories") {
        $(selectCatItem).filter(".bookingor-active").removeClass("bookingor-active");
        $(el).addClass("bookingor-active");
        return;
      }
      if (section === "extra") {
        $(el).toggleClass("bookingor-active");
        var checkbox = $(el).find(".extra-services");
        checkbox.attr("checked", !checkbox.attr("checked"));
        return;
      }
      if (section === "employee") {
        $(selectEmployeeItem).filter(".bookingor-active").removeClass("bookingor-active");
        $(el).addClass("bookingor-active");
        return;
      }
      if (section === "pickedTime") {
        $(selectTimeItem).filter(".bookingor-active").removeClass("bookingor-active");
        $(el).addClass("bookingor-active");
        return;
      }
      $(selectServItem).filter(".bookingor-active").removeClass("bookingor-active");
      $(el).addClass("bookingor-active");
    }

    function removeActiveState(section = "categories") {
      const {
        categories: {
          selectCatItem
        },
        services: {
          selectServItem
        },
        subcategories: {
          selectSubcatItem
        },
      } = initState;
      $(selectCatItem).filter(".bookingor-active").removeClass("bookingor-active");
      $(selectSubcatItem).filter(".bookingor-active").removeClass("bookingor-active");
      $(selectServItem).filter(".bookingor-active").removeClass("bookingor-active");
    }

    function filterServices() {
      var {
        filtredCritiria: {
          byCategory,
          bySubcategory,
          byPrice: {
            minPrice,
            maxPrice
          },
        },
      } = initState;
      if (byCategory) {
        initState.services.filtredItems = $(initState.services.selectServItem)
          .get()
          .filter(function (item) {
            var cat = $(item).attr("data-get-category-id")
            var price = getDataSet(item).getServicePrice * 1;
            return byCategory === cat && price > minPrice && price < maxPrice;
          });
      } else {
        initState.services.filtredItems = $(initState.services.selectServItem)
          .get()
          .filter(function (item) {
            var price = getDataSet(item).getServicePrice * 1;
            return (
              price > initState.filtredCritiria.byPrice.minPrice &&
              price < initState.filtredCritiria.byPrice.maxPrice
            );
          });
      }
      removeAllElFromAList("services");
      $(initState.services.filtredItems).each(function (i, li) {
        appendElToList($(li), "services");
      });
    }

    function filterStaff() {
      var {
        filtredCritiria: {
          byStaff
        }
      } = initState
      if (byStaff) {
        initState.employee.filteredItems = $(initState.employee.selectEmployeeItem)
          .get()
          .filter(function (item) {
            $(item).attr("data-get-service-id")
          });
      }
    }
    filterStaff();

    function filterExtra() {
      var {
        filtredCritiria: {
          byExtra
        }
      } = initState
      if (byExtra) {
        $("#extra-book").removeClass("bookingor-d-none");
        initState.extra.filtredItems = $(initState.extra.extraItem)
          .get()
          .filter(function (item) {
            $(item).attr("data-get-service-id")
          });
      }
    }
    filterExtra();

    function on_location_get_service_details() {
      addActiveClass(this);
      $(this).parents().parents().parents().parents().parents().children('.bookingor-searchbar-location').val($(this).attr("data-get-location-name"));
      initState.filtredCritiria.byLocation = $(this).attr("data-get-location-id");
      var selectedStaffService = initState.filtredCritiria.byLocation;
      removeAllElFromAList("location");
      if (selectedStaffService) {
        initState.location.filtredItems = $(initState.location.locationItem).get().filter(function (el) {
          var cat = $(el).attr("data-location-id");
          return (
            selectedStaffService === cat);
        });
        $(initState.location.filtredItems).each(function (i, li) {
          $("#select-Location-1 > ul").append(li);
          // appendElToList($(li), "location");
        });
      }
    }
    $(".bookingor-full-location").on("click", on_location_get_service_details);
    var newDiv = $("<div>New div above progress bar</div>");
    $("#searchCategory").on("bind", "typeahead:select", function (ev, sgt) {
      if (sgt && isFoundASuggestion) {
        initState.categories.filtredItems = categories.filter(function (el) {
          return el.toLocaleLowerCase().includes(sgt) && sgt;
        });
        removeAllElFromAList("categories");
        if (initState.categories.filtredItems.length) {
          var items = $(initState.categories.selectCatItem)
            .get()
            .filter(function (el) {
              var cat = $(el).attr("data-category-id");
              return initState.categories.filtredItems.includes(cat);
            });
          $(items).each(function (i, li) {
            appendElToList($(li));
          });
        }
      }
    });
    $(document).on("click", "#applyBtn", function () {
      var values = $("#slider-range").slider("values");
      initState.filtredCritiria.byPrice.minPrice = values[0];
      initState.filtredCritiria.byPrice.maxPrice = values[1];
      filterServices();
    });
    $(".grid-view-time-du").hide();
    $(".service-price-grid").hide();
    $(document).on("click", "#listView", function () {
      if (isGridView) isGridView = !isGridView;
      if (!isGridView) {
        $(".service-price-grid").hide();
        $(".price-duration-no-grid").show();
        $(".grid-view-time-du").hide();
        $(servList).addClass("service-scroll");
        $(initState.services.selectServItem).addClass("service-list-view");
        if (!selectShopEmployeeList.hasClass("list")) {
          selectShopEmployeeList.find("ul li img").each(function (i, el) {
            if ($(el).hasClass("bookingor-active")) {
              $(el).parent("div").parent("div").parent("li").addClass("bookingor-active");
            }
          });
          selectShopEmployeeList.addClass("list");
        }
      }
    });
    $(document).on("click", "#gridView", function () {
      if (!isGridView) isGridView = !isGridView;
      if (isGridView) {
        $(".service-price-grid").show();
        $(initState.services.selectServItem).removeClass("service-list-view");
        $(servList).removeClass("service-scroll");
        $(".price-duration-no-grid").hide();
        $(".grid-view-time-du").show();
        $(initState.services.selectServItem).closest(".price-duration-in-image").appendTo(".f-service-image");
        $(initState.services.selectServItem).css(
          "width",
          "calc((100% / 2) - 10px)"
        );
        if (selectShopEmployeeList.hasClass("list")) {
          selectShopEmployeeList.find("ul li .bookingor-full-services, .boookingor-full-categories ").each(function (i, el) {
            if ($(el).hasClass("bookingor-active")) {
              $(el).removeClass("bookingor-active");
              selectShopEmployeeList.find("img").each(function (_, el) {
                if ($(el).hasClass("bookingor-active")) {
                  $(el).removeClass("bookingor-active");
                }
              });
              $(el).find("img").addClass("bookingor-active");
            }
          });
          selectShopEmployeeList.removeClass("list");
        }
      }
    });

    function clk_filter_services() {
      initState.categories.activeItem = this;
      initState.filtredCritiria.byCategory = $(this).find(':selected').attr("data-category-id");
      var selectedCat = initState.filtredCritiria.byCategory;
      removeAllElFromAList("services");
      //find jquery onchange.
      if (selectedCat) {
        initState.services.filtredItems = $(initState.services.selectServItem).get().filter(function (el) {
          var search_services = $(".bookingor-search-all-service");
          search_services.hide();
          search_services.filter(function () {
            return $(this).attr("data-get-category-id") === selectedCat;
          }).show();
          var cat = $(el).attr("data-get-category-id");
          var price = getDataSet(el).getServicePrice * 1;
          return (
            selectedCat === cat ||
            price > initState.filtredCritiria.byPrice.minPrice &&
            price < initState.filtredCritiria.byPrice.maxPrice
          );
        });
        if (initState.services.filtredItems.length === 0) {
          $(".blank_wraing").removeClass("bookingor-d-none");
        } else {
          $(".blank_wraing").addClass("bookingor-d-none");
          $(initState.services.filtredItems).each(function (i, li) {
            servList.append(li);
          });
          $(".bookingor-full-services").on("click", clicked_filter_location);
          $(".bookingor-full-services").on("click", get_staff_details);
          $(".bookingor-full-subcategories").on("click", clk_filter_subcategory);
          $(".bookingor-full-services").on("click", clk_filter_extra);
        }
      } else {
        $(initState.services.selectServItem).each(function (i, li) {
          servList.append(li);
        });
      }
    }
    $("#bookingor-6-category").on("change", clk_filter_services);
    $("#searchService-1").on("keyup", function (e) {
      if ($(this).val() === "" || $(this).val().length > 1) {
        appendElToList(initState.services.selectServItem, "services");
      }
      if ($(this).empty()) {
        appendElToList(initState.services.selectServItem, "services");
      }
      var value = $(this).val().toLowerCase();
      $(".search-show-all div ").filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        var key = e.which;
        if (key === 40) {
          e.preventDefault();
          $currentLi = $currentLi.next();
          if ($currentLi.length === 0)
            $currentLi = $('.cv_item').first().closest('li');
          $('.cv_item').removeClass('active-link');
          $link = $currentLi.find('.cv_item');
          $link.addClass('active-link');
        }
        if (key === 13 && $("#searchService-1, #searchLocation").val().length > 1) {
          e.preventDefault();
          $(".search-show-all").children(":visible").eq(0).trigger("click");
        }
        if (key === 8) {
          appendElToList(initState.services.selectServItem, "services");
        }
      });
    });

    function filterSearchServices(e) {
      addActiveClass(this);
      $(this).parents().parents().parents().parents().parents().children().children('.bookingor-searchbar-2').val($(this).attr("data-get-service-name"));
      initState.services.activeItem = this;
      initState.filtredCritiria.byService = $(this).attr("data-get-service-id");
      var data_service_id = initState.filtredCritiria.byService;
      removeAllElFromAList("services");
      if (data_service_id) {
        initState.services.filtredItems = $(initState.services.selectServItem).get().filter(function (el) {
          var cat = $(el).attr("data-service-id");
          return (
            data_service_id === cat);
        });
        if (initState.services.filtredItems.length === 0) {} else {
          $(initState.services.filtredItems).each(function (i, li) {
            appendElToList($(li), "services");
          });
        }
      } else {}
      $(".bookingor-full-services").on("click", clicked_filter_location);
      $(".bookingor-full-services").on("click", get_staff_details);
      $(".bookingor-full-subcategories").on("click", clk_filter_subcategory);
      $(".bookingor-full-services").on("click", clk_filter_extra);
    }
    $(".bookingor-search-all-service").on("click", filterSearchServices);
    $(".location-2").on('click', function (e) {
      e.preventDefault();
      $(this).parents().parents().parents().parents().parents().children('.bookingor-searchbar-location').val($(this).text());
      var data_location_id = $(this).attr("data-get-location-id");
      var filteredItems = $(".all-services-shw").children("li").filter('[data-get-location-id="' + data_location_id + '"]');
      selectServItem.hide();
      filteredItems.show();
    });
    $(document).on("click", ".bookingor-location-all", function () {
      $(".bookingor-location-all").removeClass("bookingor-active");
      $(this).addClass("bookingor-active");
    });

    function clicked_filter_location() {
      initState.location.activeItem = this;
      $(".bookingor-location-all").removeClass("bookingor-active");
      $(this).addClass("bookingor-active");
      if ($(this).hasClass("bookingor-active")) {
        selectCatItem.removeClass("bookingor-active");
        $(this).parent().prev().addClass("bookingor-active");
      }
      initState.filtredCritiria.byService = $(this).attr("data-get-location-id");
      var selectedCat = initState.filtredCritiria.byService;
      removeAllElFromAList("location");
      if (selectedCat) {
        initState.location.filtredItems = $(initState.location.locationItem).get().filter(function (el) {
          var cat = $(el).attr("data-location-id");
          var catArray = selectedCat.split(",");
          var matchedId = null;
          catArray.forEach(function (catId, i) {
            if (cat === catId) {
              return matchedId = catId;
            }
          });
          return matchedId !== null;
        });
        $(initState.location.filtredItems).each(function (i, li) {
          locationList.append($(li));
        });
      }
    }

    function clk_filter_subcategory() {
      initState.subcategories.activeItem = this;
      $(".bookingor-full-subcategories").removeClass("bookingor-active");
      $(this).addClass("bookingor-active");
      if ($(this).hasClass("bookingor-active")) {
        selectCatItem.removeClass("bookingor-active");
        $(this).parent().prev().addClass("bookingor-active");
      }
      initState.filtredCritiria.bySubcategory = $(this).attr("data-subcategory-id")
      var selectedCat = initState.filtredCritiria.bySubcategory;
      removeAllElFromAList("services");
      if (selectedCat) {
        initState.services.filtredItems = $(initState.services.selectServItem).get().filter(function (el) {
          var cat = $(el).attr("data-subcategory-id");
          var catArray = cat.split(",");
          var matchedId = null;
          catArray.forEach(function (catId, i) {
            if (selectedCat === catId) {
              return matchedId = catId;
            }
          });
          return selectedCat === matchedId;
        });
        $(initState.services.filtredItems).each(function (i, li) {
          appendElToList($(li), "services");
        });
        $(".bookingor-full-services").on("click", get_staff_details);
        $(".bookingor-full-services").on("click", clk_filter_extra);
      }
    }
    $(".bookingor-full-subcategories").on("click", clk_filter_subcategory);

    function clk_filter_extra() {
      initState.services.activeItem = this;
      initState.filtredCritiria.byService = $(this).attr("data-service-id");
      initState.filtredCritiria.byService;
      var selectedCat = initState.filtredCritiria.byService;
      extraList.empty();
      $("#main-book").attr("data-extra-show", 0);
      $(this).attr("data-repeat-status");
      removeAllElFromAList("extra");
      //find jquery onchange.
      if (selectedCat) {
        initState.extra.filtredItems = $(initState.extra.extraItem).get().filter(function (el) {
          var cat = $(el).attr("data-get-service-id");
          return (
            selectedCat === cat);
        });
        $(initState.extra.filtredItems).each(function (i, li) {
          if (li === "") {}
          extraList.append(li);
          $("#main-book").attr("data-extra-show", 1);
          $(li).removeClass("bookingor-d-none");
        });
      }
    }

    function get_staff_details() {
      initState.services.activeItem = this;
      initState.filtredCritiria.byService = $(this).attr("data-service-id");
      var selectedStaffService = initState.filtredCritiria.byService;
      removeAllElFromAList("employee");
      if (selectedStaffService) {
        initState.employee.filteredItems = $(initState.employee.selectEmployeeItem).get().filter(function (el) {
          var get_service_id = $(el).attr("data-get-service-id");
          var cat = $(el).attr("data-subcategory-id");
          var catArray = get_service_id.split(",");
          var matchedId = null;
          catArray.forEach(function (catId, i) {
            if (selectedStaffService === catId) {
              return matchedId = catId;
            }
          });
          return (
            selectedStaffService === matchedId);
        });
        $(initState.employee.filteredItems).each(function (i, li) {
          employeeList.append($(li));
        });
      }
    }
    $(".bookingor-full-services").on("click", clicked_filter_location);
    $(".bookingor-full-services").on("click", clk_filter_extra);
    $(".bookingor-full-subcategories").on("click", clk_filter_extra);
    $(".bookingor-full-services").on("click", get_staff_details);

    function clk_filter_repeat() {
      addActiveClass(this);
      initState.services.activeItem = this;
      var status = $(this).attr("data-repeat-status");
      var selectedCat = initState.filtredCritiria.byService;
      extraList.empty();
      removeAllElFromAList("extra");
      //find jquery onchange.
      if (selectedCat) {
        initState.extra.filtredItems = $(initState.extra.extraItem).get().filter(function (el) {
          var cat = $(el).attr("data-get-service-id");
          return (
            selectedCat === cat);
        });
        $(initState.extra.filtredItems).each(function (i, li) {
          extraList.append(li);
          $(li).removeClass("bookingor-d-none");
        });
      }
    }
    $(document).on("click", ".bookingor-full-services", function () {
      addActiveClass(this, "services");
      initState.services.activeItem = $(this);
      initState.filtredCritiria.byService = $(this).attr("data-repeat-status");
      if ($(this).attr("data-repeat-status") === "1") {
        $("#bookingor-repeat-book-line").removeClass("bookingor-d-none");
        $("#repeat-book").attr("data-repeat", 1);
      } else {
        $("#bookingor-repeat-book-line").addClass("bookingor-d-none");
        $("#repeat-book").attr("data-repeat", 0);
      }
    });
    $("#skip-recurring").on("click", function () {
      $("#bookingor-repeat-book-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
      $("#bookingor-repeat-book-line").addClass("bookingor-d-none");
    })
    var statusCheckDateTime = false;
    $(document).on("click", "#book-ready-design-2", function () {
      var {
        employee,
        pickedTime
      } = initState;
      var employeeList = $("#selectListEmployee-1 > ul");
      var selectTimeItem = $(".select-picktime-1");
      var times = selectTimeItem.hasClass("bookingor-active");
      if ($("#selectPickTime-1").children().length === 0 || !$(".select-picktime-1").hasClass("bookingor-active")) {
        $("#picktimeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        return false;
      } else if (times) {
        $(this).parents("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
        $(this).parents("#bookingor-pick-date-time-book").next().removeClass("bookingor-d-none");
        $("#picktimeWarning").addClass("bookingor-d-none");
        $("#bookingor-date-time-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-date-time-line").children().children().eq(1).addClass("bookingor-active-h-line");
        if (!statusCheckDateTime) {
          $("#bookingor-date-time-line").children().children().eq(0).append(status_check);
          statusCheckDateTime = true;
        }
        if ($("#bookingor-date-time-line").next().hasClass("bookingor-d-none")) {
          $("#bookingor-date-time-line").next().next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
          $(this).parents().next().hasClass("bookingor-d-none") ? null : $("#bookingor-services-line").next().next().children().eq(1).children().addClass("boookingor-status-active-text").closest(".bookingor-status-active-curernt-cricle").parent().next().addClass("boookingor-status-active-text");
        } else {
          $("#bookingor-date-time-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
        }
        $(this).parents("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
        selectedPickedTime = getDataSet(pickedTime.activeItem);
      }
    });
    var {
      employee,
      pickedTime
    } = initState;
    $(document).on("click", "#location-start", function (e) {
      e.preventDefault();
      $("#location-book").removeClass("bookingor-d-none");
      $("#second-book").addClass("bookingor-d-none");
    });
    $(document).on("click", "#bookingor-location-btn-confirm-book", function (e) {
      e.preventDefault();
      $("#location-book").addClass("bookingor-d-none");
      $("#customer-book").removeClass("bookingor-d-none");
    });
    $(document).on("click", "#repeat-cont", function (e) {
      e.preventDefault();
      var employeeList = $("#selectListEmployee-1 > ul");
      var selectEmployeeItem = employeeList.find("li");
      var selectTime = $("#selectPickTime-1 > ul");
      var selectTimeItem = selectTime.find("li");
      var times = selectTimeItem.hasClass("bookingor-active");
      var employees = selectEmployeeItem.hasClass("bookingor-active");
      $(".select_warning").each(function (index) {
        if ($(this).hasClass("bookingor-d-flex")) {
          $(this).removeClass("bookingor-d-flex").addClass("bookingor-d-none");
        }
      });
      if ($("#repeat-book").attr("data-repeat") === "1") {}
      if (!times || !employees) {
        $("#picktimeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        $("#employeeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      }
      if (!employeeList.length) {
        if (!statusCheckDateTime) {
          $("#bookingor-date-time-line").children().children().eq(0).append(status_check);
          statusCheckDateTime = true;
        }
        $(this).parents("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
        $(this).parents("#bookingor-pick-date-time-book").next("#repeat-book").removeClass("bookingor-d-none");
        $("#bookingor-repeat-book-line").removeClass("bookingor-d-none");
        $("#bookingor-date-time-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-date-time-line").children().children().eq(1).addClass("bookingor-active-h-line");
        $("#bookingor-date-time-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
      } else {
        if (!statusCheckDateTime) {
          $("#bookingor-date-time-line").children().children().eq(0).append(status_check);
          statusCheckDateTime = true;
        }
        $(this).parents("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
        $(this).parents("#bookingor-pick-date-time-book").next("#repeat-book").removeClass("bookingor-d-none");
        $("#bookingor-repeat-book-line").removeClass("bookingor-d-none");
        $("#bookingor-date-time-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-date-time-line").children().children().eq(1).addClass("bookingor-active-h-line");
        $("#bookingor-date-time-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
      }
    });
    $(document).on("click", ".bookingor-full-extras", function (event) {
      if (!$(event.target).closest('.extra-max-quantity').length) {
        addActiveClass(this, "extra");
        initState.extra.activeItem = this;
        initState.filtredCritiria.byExtra = $(this).attr("data-service-get-id");
        var selectedServ = initState.filtredCritiria.byExtra;
      }
    });
    $(document).on("click", ".shop-list-1", function () {
      $(".shop-list-1").removeClass("bookingor-active");
      $(this).addClass("bookingor-active");
      initState.filtredCritiria.byStaff = $(this).attr("data-service-get-id");
      var selectedServ = initState.filtredCritiria.byStaff;
    });
    var all_pick_time = $(".all-pick-time");
    var pickSelect = all_pick_time.find("li");
    $(document).on("click", ".select-picktime-1", function () {
      $(".select-picktime-1").removeClass("bookingor-active");
      $(this).addClass("bookingor-active");
      selectedPickedTime = $(this).attr("data-time");
    });
    $(document).on("click", "#custom-calendar .week .day-container", function () {
      selectedDay = moment(this.dataset.date);
      $("#custom-calendar .week .day-container.selected").removeClass("selected");
      $(this).addClass("selected");
    });
    let get_settings = {};

    function getSettingsData() {
      $.ajax({
        url: TCN_BIND_FRONT.GET_URL,
        type: 'POST',
        data: {
          action: 'bp_settings_get_data'
        },
        success: function (result) {
          var obj = JSON.parse(result);
          $.each(obj, function (key, value) {
            get_settings.category_required = obj.category_required;
            get_settings.active_staff = obj.active_staff;
            get_settings.active_location = obj.active_location;
            get_settings.price_decimals = obj.decimal_point;
          });
        }
      });
    }
    getSettingsData();
    var mainBook = $("#main-book");
    $("#book-category-continue").on("click", function (e) {
      e.preventDefault();
      var {
        employee,
        categories,
        services,
        subcategories,
        extra
      } = initState;
      $(".select_warning").each(function (index) {
        if ($(this).hasClass("bookingor-d-flex")) {
          $(this).removeClass("bookingor-d-flex").addClass("bookingor-d-none");
        }
      });
      if (!categories.activeItem && get_settings.category_required === "on") {
        $("#categoryWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      } else if (categories.activeItem) {
        $(".bookingor-progress-bar-move").width("25%");
        $(this).parents("#main-book").addClass("bookingor-d-none");
        $(this).parents().next().removeClass("bookingor-d-none");
        $("#selectedCat").text(selectedPickedCat);
        $("#pickedService").text(selectedPickedService);
        $("#selectedPrice").text(selectedPickedPrice);
      }
    });
    $("#back-category").on("click", function (e) {
      e.preventDefault();
      $(".bookingor-progress-bar-move").width("10%");
      $(this).parents("#bookingor-service-book").addClass("bookingor-d-none");
      $(this).parents().prev().removeClass("bookingor-d-none");
    });
    $("#back-employee").on("click", function (e) {
      e.preventDefault();
      $(".bookingor-progress-bar-move").width("25%");
      $("#bookingor-staff-line").children().children().eq(0).removeClass("bookingor-status-active-line");
      $("#bookingor-staff-line").children().eq(1).children().removeClass("boookingor-status-active-text");
      $("#bookingor-staff-line").children().children().eq(1).removeClass("bookingor-active-h-line");
      $("#bookingor-services-line").next().children().children().eq(0).removeClass("bookingor-status-active-curernt-cricle");
      $(this).parents("#second-book").addClass("bookingor-d-none");
      $(this).parents().prev().removeClass("bookingor-d-none");
    });
    $("#back-location-btn").on("click", function (e) {
      e.preventDefault();
      $("#bookingor-location-line").children().children().eq(0).removeClass("bookingor-status-active-line");
      $("#bookingor-location-line").children().eq(1).children().removeClass("boookingor-status-active-text");
      $("#bookingor-location-line").children().children().eq(1).removeClass("bookingor-active-h-line");
      $("#bookingor-location-line").children().children().eq(0).removeClass("bookingor-status-active-curernt-cricle");
      $(".bookingor-progress-bar-move").width("25%");
      $("#location-book").addClass("bookingor-d-none");
      $("#second-book").removeClass("bookingor-d-none");
      if (get_settings.active_staff !== "on") {
        $(this).parents("#location-book").addClass("bookingor-d-none");
        $(this).parents().prev().removeClass("bookingor-d-none");
      }
    });
    $("#bookingor-time-back-btn").on("click", function (e) {
      $(".bookingor-progress-bar-move").width("25%");
      $(this).parents("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
      $(this).parents().prev().removeClass("bookingor-d-none");
      $("#bookingor-date-time-line").children().children().eq(0).removeClass("bookingor-status-active-line");
      $("#bookingor-date-time-line").children().eq(1).children().removeClass("boookingor-status-active-text");
      $("#bookingor-date-time-line").children().children().eq(1).removeClass("bookingor-active-h-line");
      $("#bookingor-date-time-line").children().children().eq(0).removeClass("bookingor-status-active-curernt-cricle");
    });
    $("#repeat-b-back").on("click", function (e) {
      e.preventDefault();
      $(this).parents("#repeat-book").addClass("bookingor-d-none");
      $(this).parents().prev().removeClass("bookingor-d-none");
      $("#bookingor-repeat-book-line").children().children().eq(0).removeClass("bookingor-status-active-line");
      $("#bookingor-repeat-book-line").children().eq(1).children().removeClass("boookingor-status-active-text");
      $("#bookingor-repeat-book-line").children().children().eq(1).removeClass("bookingor-active-h-line");
      $("#bookingor-repeat-book-line").children().children().eq(0).removeClass("bookingor-status-active-curernt-cricle");
    });
    $("#bookingor-time-back-btn").on("click", function (e) {
      if (get_settings.active_location !== "on") {
        $(this).parents("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
        $(this).parents().prev().removeClass("bookingor-d-none");
      }
    });
    $(document).on("click", "#customer-back-main", function () {
      var repeats = $("#repeat-book").attr("data-repeat");
      if (repeats === "1") {
        $(this).parents("#customer-book").addClass("bookingor-d-none");
        $(this).parents().prev().removeClass("bookingor-d-none");
        $("#bookingor-customer-book-line").children().children().eq(0).removeClass("bookingor-status-active-line");
        $("#bookingor-customer-book-line").children().eq(1).children().removeClass("boookingor-status-active-text");
        $("#bookingor-customer-book-line").children().children().eq(1).removeClass("bookingor-active-h-line");
        $("#bookingor-customer-book-line").children().children().eq(0).removeClass("bookingor-status-active-curernt-cricle");
      } else {
        $(this).parents("#customer-book").addClass("bookingor-d-none");
        $(this).parents().prev().removeClass("bookingor-d-none");
        $("#bookingor-customer-book-line").children().children().eq(0).removeClass("bookingor-status-active-line");
        $("#bookingor-customer-book-line").children().eq(1).children().removeClass("boookingor-status-active-text");
        $("#bookingor-customer-book-line").children().children().eq(1).removeClass("bookingor-active-h-line");
        $("#bookingor-customer-book-line").children().children().eq(0).removeClass("bookingor-status-active-curernt-cricle");
      }
    });
    var statusCheckRepeat = false;
    $("#repeat-b-cont").on("click", function (e) {
      e.preventDefault();
      $(this).parents("#repeat-book").addClass("bookingor-d-none");
      $(this).parents("#repeat-book").next().removeClass("bookingor-d-none");
      if (!statusCheckRepeat) {
        $("#bookingor-repeat-book-line").children().children().eq(0).append(status_check);
        statusCheckRepeat = true;
      }
      $("#bookingor-repeat-book-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
      $("#bookingor-repeat-book-line").children().children().eq(0).addClass("bookingor-status-active-line");
      $("#bookingor-repeat-book-line").children().children().eq(1).addClass("bookingor-active-h-line");
    });
    var statusCheckemplyee = false;
    $("#next-employee").on("click", function (e) {
      e.preventDefault();
      var {
        employee,
        categories,
        services,
        subcategories,
        extra
      } = initState;
      var employeeList = $("#selectListEmployee-1 > ul");
      var selectEmployeeItem = employeeList.find("li");
      var employees = selectEmployeeItem.hasClass("bookingor-active");
      if (!employees) {
        $("#employeeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        return false;
      }
      if (employees) {
        $(".bookingor-progress-bar-move").width("35%");
        $("#second-book").addClass("bookingor-d-none");
        $("#location-book").removeClass("bookingor-d-none");
        $("#bookingor-staff-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-staff-line").children().children().eq(1).addClass("bookingor-active-h-line");
        $("#bookingor-staff-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
        $(this).parents().next().hasClass("bookingor-d-none") ? null : $("#bookingor-staff-line").next().children().eq(1).children().addClass("boookingor-status-active-text");
        $("#main-book").addClass("bookingor-d-none");
        $(this).parents("#main-book").next().removeClass("bookingor-d-none");
        if (!statusCheckemplyee) {
          $("#bookingor-staff-line").children().children().eq(0).append(status_check);
          statusCheckemplyee = true;
        }
      }
      if (get_settings.active_location !== "on") {
        $(this).parents("#second-book").addClass("bookingor-d-none");
        $(this).parents().next().removeClass("bookingor-d-none");
      }
    });
    var statusChecklocation = false;
    $("#next-location-btn").on("click", function (e) {
      e.preventDefault();
      var {
        location,
        categories,
        services,
        subcategories,
        extra
      } = initState;
      var locationList = $("#select-Location-1 > ul");
      var locationItem = locations.find("li");
      var location = locationItem.hasClass("bookingor-active");
      if (!location.activeItem) {
        $("#locationWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      }
      if (location) {
        $(".bookingor-progress-bar-move").width("45%");
        $(this).parents("#location-book").addClass("bookingor-d-none");
        $(this).parents().next().removeClass("bookingor-d-none");
        if (!statusChecklocation) {
          $("#bookingor-location-line").children().children().eq(0).append(status_check);
          statusChecklocation = true;
        }
        $("#bookingor-location-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-location-line").children().children().eq(1).addClass("bookingor-active-h-line");
        $(this).parents().next().hasClass("bookingor-d-none") ? null : $("#bookingor-location-line").next().children().eq(1).children().addClass("boookingor-status-active-text");
        $("#bookingor-location-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().addClass("boookingor-status-active-text");
      }
    });
    var statusCheckservice = false;
    $("#ctBtn").on("click", function (e) {
      e.preventDefault();
      var {
        employee,
        services,
        subcategories,
        extra,
      } = initState;
      $(".select_warning").each(function (index) {
        if ($(this).hasClass("d-flex")) {
          $(this).removeClass("d-flex").addClass("bookingor-d-none");
        }
      });

      if ($("#main-book").attr("data-extra-show") === "0") {
        $("#second-book").removeClass("bookingor-d-none");
        $("#bookingor-service-book").addClass("bookingor-d-none");
        $("#main-book").addClass("bookingor-d-none");
        $(this).parents("#main-book").next().removeClass("bookingor-d-none");
        $("#bookingor-services-line").next().next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle");
        $(this).parents().next().hasClass("bookingor-d-none") ? null : $("#bookingor-services-line").next().next().children().eq(1).children().addClass("boookingor-status-active-text").closest(".bookingor-status-active-curernt-cricle").parent().next().addClass("boookingor-status-active-text");
        $(".sub-price-extra").hide();
        $("#bookingor-services-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-services-line").children().children().eq(1).addClass("bookingor-active-h-line");
        $("#bookingor-services-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
        if (!statusCheckservice) {
          $("#bookingor-services-line").children().children().eq(0).append(status_check);
          statusCheckservice = true;
        }
      }
      if (get_settings.category_required === "on") {
        $("#categoryWarning").removeClass("bookingor-d-none").addClass("d-flex");
        $("#back-category").remove();
      } else if (!services.activeItem) {
        $("#serviceWarning").children().eq(0).removeClass("bookingor-d-none").addClass("d-flex");
      } else if (services.activeItem) {
        $(".bookingor-progress-bar-move").width("35%");
        $(this).parents("#bookingor-service-book").addClass("bookingor-d-none");
        $(this).parents("#main-book").next().removeClass("bookingor-d-none");
        $("#bookingor-services-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-services-line").children().children().eq(1).addClass("bookingor-active-h-line");
        if ($("#bookingor-services-line").next().hasClass("bookingor-d-none")) {
          $("#bookingor-services-line").next().next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle");
          $(this).parents().next().hasClass("bookingor-d-none") ? null : $("#bookingor-services-line").next().next().children().eq(1).children().addClass("boookingor-status-active-text").closest(".bookingor-status-active-curernt-cricle").parent().next().addClass("boookingor-status-active-text");
        } else {
          $("#bookingor-services-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().addClass("boookingor-status-active-text");
        }
        if (!statusCheckservice) {
          $("#bookingor-services-line").children().children().eq(0).append(status_check);
          statusCheckservice = true;
        }
        $("#main-book").addClass("bookingor-d-none");
        $(this).parents("#main-book").next().removeClass("bookingor-d-none");
      } else {
        $("#extra-show").removeClass("side-nav-visible");
        return true;
      }
    });
    var statusCheckExtra = false;
    $("#extra-btn-cont").on("click", function (e) {
      var {
        employee,
        categories,
        services,
        extra,
      } = initState;
      e.preventDefault();
      if (!extra.activeItem) {
        $("#extraWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      } else {
        $("#main-book").addClass("bookingor-d-none");
        $(this).parents("#main-book").next().removeClass("bookingor-d-none");
        if (!statusCheckExtra) {
          $("#bookingor-extra-line").children().children().eq(0).append(status_check);
          statusCheckExtra = true;
        }
        $("#bookingor-extra-line").children().children().eq(0).addClass("bookingor-status-active-line");
        $("#bookingor-extra-line").children().children().eq(1).addClass("bookingor-active-h-line");
        $("#bookingor-extra-line").next().children().children().eq(0).addClass("bookingor-status-active-curernt-cricle").closest(".bookingor-status-active-curernt-cricle").parent().next().children().addClass("boookingor-status-active-text");
        var add_extra_line = ``
        $("#bookingor-service-book").addClass("bookingor-d-none");
        $("#second-book").removeClass("bookingor-d-none");
      }
    });
    $("#main-back-main").on("click", function (e) {
      e.preventDefault();
      $("#main-book").attr("data-extra-show", 0);
      $("#bookingor-extra-line").addClass("bookingor-d-none");
      if ($("#main-book").attr("data-extra-show") === "0") {
        $("#bookingor-extra-line").children().children().eq(0).removeClass("bookingor-status-active-line");
        $("#bookingor-extra-line").children().children().eq(1).removeClass("bookingor-active-h-line");
        $(".sub-price-extra").hide();
        $("#extra-show").removeClass("side-nav-visible");
      }
    });
    $("#second-b-back").on("click", function () {

        $("#second-book").addClass("bookingor-d-none");
        $("#main-book").removeClass("bookingor-d-none");
      
    });
    $(document).on("click", "#customer-book-back", function () {
      $("#customer-payment").addClass("bookingor-d-none");
      $("#customer-book").removeClass("bookingor-d-none");
      $("#bookingor-all-tabs-height").removeClass("bookingor-fix-height");
      $("#bookingor-customer-payment-line").children().children().eq(0).removeClass("bookingor-status-active-line");
      $("#bookingor-customer-payment-line").children().eq(1).children().removeClass("boookingor-status-active-text");
      $("#bookingor-customer-payment-line").children().children().eq(1).removeClass("bookingor-active-h-line");
      $("#bookingor-customer-payment-line").children().children().eq(0).removeClass("bookingor-status-active-curernt-cricle");
    });
  });

})(jQuery);