(function ($) {
  'use strict';

  $(document).ready(function ($) {
    var $ = jQuery.noConflict();
    var
      selectedPickedCat,
      selectedPickedService,
      selectedPickedPrice,
      isFoundASuggestion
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
    var catList = $("#boookingor-category-design-8");
    var selectCatItem = catList.find("option");
    var subcateList = $(".bookingor-subcategory-main");
    var selectSubcatItem = subcateList.children(".bookingor-full-subcategories");
    var extras = $("#selectExtra-2");
    var extraItem = extras.find("li");
    var extraList = $("#selectExtra-2 > ul");
    var locationList = $("#bookingor-location-design-8");
    var locationItem = locationList.find("option");
    var repeats = $("#repeat-book");
    var repeatItem = repeats.attr("data-repeat");
    var servList = $("#front-get-category-for-services");
    var selectServItem = servList.find("option");
    var employeeList = $("#front-select-staffs");
    var selectEmployeeItem = employeeList.find("option");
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

    function removeAllElFromAList(sections) {
      if (sections === "categories") {
        var firstChild = catList.children().first();
        catList.empty();
        catList.append(firstChild);
        return;
      }
      if (sections === "services") {
        let childs = servList[0].children;
        var firstChild = servList.children().first();
        servList.empty();
        servList.append(firstChild);
        return;
      }
      if (sections === "employee") {
        var firstChild = employeeList.children().first();
        employeeList.empty();
        employeeList.append(firstChild);
        return;
      }
      if (sections === "subcategories") {
        var firstChild = subcateList.children().first();
        subcateList.empty();
        subcateList.append(firstChild);
        return;
      }
      if (sections === "location") {
        var firstChild = locationList.children().first();
        locationList.empty();
        locationList.append(firstChild);
        return;
      }
    }

    /**
     * Appends an element to a list
     * @param {HTMLElement} el The element to be appended
     * @param {string} section The section of the list to append to. Valid values are:
     *   - "categories"
     *   - "services"
     *   - "employee"
     *   - "extra"
     *   - "location"
     */
    function appendElToList(el, section) {
      if (!el || !section) {
        return;
      }
      var list = null;
      if (el && section === "categories") {
        list = catList;
      }
      if (el && section === "services") {
        list = servList;
      }
      var n_list = employeeList;
      if (el && section === "employee") {
        list = employeeList;
      }
      var e_list = extraList;
      if (el && section === "extra") {
        list = extraList;
      }
      var e_list = locationList;
      if (el && section === "location") {
        list = locationList;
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


    /**
     * Adds a class 'bookingor-active' to a given element and removes it from all other elements in the same list.
     * @param {HTMLElement} el - Element to add the class to.
     * @param {string} section - Section of the booking process. Can be one of:
     *   - "categories"
     *   - "services"
     *   - "employee"
     *   - "extra"
     *   - "location"
     *   - "pickedTime"
     */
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

    /**
     * This function filters extra items based on the selected service and category.
     * It looks through all the extra items, and if the selected service matches the
     * data-get-service-id attribute of the extra item, it will be part of the 
     * filtered items.
     * If the selected service does not exists, it will be hidden.
     */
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
    $("#applyBtn").on('click', function () {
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
    $("#gridView").on('click', function () {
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

    /**
     * @description Handles the click event on the filter services select box.
     * Updates the filtredCritiria.byCategory in the initState object.
     * If the selected category is not empty, filters the services based on the
     * selected category. If the filtered services array is empty, shows the blank
     * warning message else hides the message and appends the filtered services to
     * the services list.
     * If the selected category is empty, appends all the services to the services
     * list.
     * @param {Element} this The select box element which triggered the event.
     * @listens click
     */
    function clk_filter_services() {
      addActiveClass(this);
      initState.categories.activeItem = this;
      initState.filtredCritiria.byCategory = $(this).find(':selected').attr("data-category-id");
      var selectedCat = initState.filtredCritiria.byCategory;
      if (selectedCat) {
        initState.services.filtredItems = $(initState.services.selectServItem).get().filter(function (el) {
          removeAllElFromAList("services");
          var cat = $(el).attr("data-category-get-id");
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
        }
      } else {
        $(initState.services.selectServItem).each(function (i, li) {
          servList.append(li);
        });
      }
    }
    $("#boookingor-category-design-8").on('click', clk_filter_services);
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

    /**
     * This function is called when a user clicks on a service in the search panel.
     * It filters the services panel to only show services that match the
     * selected service. It also sets the value of the search bar to the
     * selected service name.
     */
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
      $(".bookingor-full-services").on('click', get_staff_details);
      $(".bookingor-full-subcategories").on('click', clk_filter_subcategory);
      $(".bookingor-full-services").on('click', clk_filter_extra);
    }
    $(".bookingor-search-all-service").on('click', filterSearchServices);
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

    /**
     * This function is called when a location is selected from the location dropdown.
     * It filters the services based on the selected location and updates the
     * location list. It also sets the value of the search bar to the selected
     * service name.
     *
     */
    function clicked_filter_location() {
      initState.location.activeItem = $(this).find("option:selected");
      initState.filtredCritiria.byService = $(this).find("option:selected").attr("data-location-get-id");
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

    /**
     * This function is called when a subcategory is selected from the subcategory dropdown.
     * It filters the services based on the selected subcategory and updates the
     * subcategory list. It also sets the value of the search bar to the selected
     * subcategory name.
     */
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
        $(".bookingor-full-services").on('click', get_staff_details);
        $(".bookingor-full-services").on('click', clk_filter_extra);
      }
    }
    $(".bookingor-full-subcategories").on('click', clk_filter_subcategory);

    /**
     * This function is called when a service is selected from the service dropdown.
     * It filters the extras based on the selected service and updates the
     * extra list. It also sets the value of the search bar to the selected
     * service name.
     */
    function clk_filter_extra() {
      initState.services.activeItem = this;
      initState.filtredCritiria.byService = $(this).find(':selected').attr("data-service-id");
      initState.filtredCritiria.byService;
      var selectedCat = initState.filtredCritiria.byService;
      extraList.empty();
      $("#extra-show").attr("data-extra-show", 0);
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
          $("#extra-show").attr("data-extra-show", 1);
          $(li).removeClass("bookingor-d-none");
        });
      }
    }

    /**
     * This function is called when a location is selected from the location dropdown.
     * It filters the services based on the selected location and updates the
     * services list. It also sets the value of the search bar to the selected
     * location name.
     */
    function on_location_get_service_details() {
      initState.location.activeItem = $(this).find('option:selected');
      initState.filtredCritiria.byLocation = $(this).find('option:selected').attr("data-get-service-id");
      var selectedStaffService = initState.filtredCritiria.byLocation;
      if (selectedStaffService) {
        initState.services.filtredItems = $(initState.services.selectServItem).get().filter(function (el) {
          var get_service_id = $(el).attr("data-service-id");
          var catArray = selectedStaffService.split(",");
          var matchedId = null;
          catArray.forEach(function (catId, i) {
            if (get_service_id === catId) {
              return matchedId = catId;
            }
          });
          return (
            get_service_id === matchedId);
        });
        $(initState.services.filtredItems).each(function (i, li) {
          appendElToList($(li), "services");
        });
      } else {
        $(initState.services.selectServItem).each(function (i, li) {
          appendElToList($(li), "services");
        });
      }
    }

    /**
     * This function is called when a staff is selected from the staff dropdown.
     * It filters the services based on the selected staff and updates the
     * services list. It also sets the value of the search bar to the selected
     * staff name.
     */
    function on_staff_get_service_details() {
      initState.employee.activeItem = $(this).find('option:selected');
      initState.filtredCritiria.byStaff = $(this).find('option:selected').attr("data-get-service-id");
      var selectedStaffService = initState.filtredCritiria.byStaff;
      removeAllElFromAList("services");
      if (selectedStaffService) {
        initState.services.filtredItems = $(initState.services.selectServItem).get().filter(function (el) {
          var get_service_id = $(el).attr("data-service-id");
          var catArray = selectedStaffService.split(",");
          var matchedId = null;
          catArray.forEach(function (catId, i) {
            if (get_service_id === catId) {
              return matchedId = catId;
            }
          });
          return (
            get_service_id === matchedId);
        });
        $(initState.services.filtredItems).each(function (i, li) {
          appendElToList($(li), "services");
        });
      } else {
        $(initState.services.selectServItem).each(function (i, li) {
          appendElToList($(li), "services");
        });
      }
    }
    $("#front-select-staffs").on('change', on_staff_get_service_details);

    /**
     * This function is called when a service is selected from the service dropdown.
     * It filters the staff based on the selected service and updates the
     * staff list. It also sets the value of the search bar to the selected
     * service name.
     */
    function on_service_staff_details() {
      initState.services.activeItem = $(this).find("option:selected");
      initState.filtredCritiria.byService = $(this).find("option:selected").attr("data-service-id");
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
      } else {
        $(initState.employee.selectEmployeeItem).each(function (i, li) {
          employeeList.append(li);
        });
      }
    }

    /**
     * This function is called when a category is selected from the category dropdown.
     * It filters the categories based on the selected category and updates the
     * category list. It also sets the value of the search bar to the selected
     * category name.
     */

    function on_service_category_details() {
      initState.filtredCritiria.byService = $(this).find(':selected').attr("data-category-get-id");
      var selectedCat = initState.filtredCritiria.byService;
      if (selectedCat) {
        removeAllElFromAList("categories");
        initState.categories.filtredItems = $(initState.categories.selectCatItem).get().filter(function (el) {
          var cat = $(el).attr("data-category-id");
          return (selectedCat === cat);
        });
        $(initState.categories.filtredItems).each(function (i, li) {
          $("#boookingor-category-design-8").append(li);
        })
      } else {}
    }
    $("#front-get-category-for-services").on('change', on_service_staff_details);
    $("#front-get-category-for-services").on('change', on_service_category_details);
    $("#front-get-category-for-services").on('change', clicked_filter_location);
    $("#front-get-category-for-services").on('change', clk_filter_extra);
    $(".bookingor-full-subcategories").on('click', clk_filter_extra);

    /**
     * This function is called when a location is selected from the location dropdown.
     * It filters the staff based on the selected location and updates the
     * staff list. It also sets the value of the search bar to the selected
     * location name.
     */
    function on_location_get_staff_details() {
      initState.services.activeItem = this;
      initState.filtredCritiria.byLocation = $(this).attr("data-location-id");
      var selectedStaffService = initState.filtredCritiria.byLocation;
      removeAllElFromAList("employee");
      if (selectedStaffService) {
        initState.employee.filteredItems = $(initState.employee.selectEmployeeItem).get().filter(function (el) {
          var get_service_id = $(el).attr("data-get-location-id");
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
    $(".bookingor-widget-location").on('change', on_location_get_staff_details);
    $("#bookingor-location-design-8").on('change', on_location_get_service_details);

    function on_staff_get_location_details() {
      initState.employee.activeItem = $(this).find('option:selected');
      initState.filtredCritiria.byStaff = $(this).find('option:selected').attr("data-get-location-id");
      var selectedStaffService = initState.filtredCritiria.byStaff;
      removeAllElFromAList("location");
      if (selectedStaffService) {
        initState.location.filtredItems = $(initState.location.locationItem).get().filter(function (el) {
          var get_service_id = $(el).attr("data-location-id");
          var catArray = selectedStaffService.split(",");
          var matchedId = null;
          catArray.forEach(function (catId, i) {
            if (get_service_id === catId) {
              return matchedId = catId;
            }
          });
          return (
            get_service_id === matchedId);
        });
        $(initState.location.filtredItems).each(function (i, li) {
          $("#bookingor-location-design-8").append(li);
        });
      }
    }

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
    $(document).on("change", "#front-get-category-for-services", function () {
      var repeat_status = $(this).find(':selected').attr("data-repeat-status");
      $("#repeat-book").attr("data-repeat", repeat_status);
      if (repeat_status === 1) {
        $("#check-repeat").children().text("Continue");
        $("#check-repeat").children().attr("id", "repeat-cont");
      } else {
        $("#check-repeat").children().text("Book");
        $("#check-repeat").children().attr("id", "book-ready-design-2");
      }
      var selectedServ = initState.filtredCritiria.byService;
    });
    $("#repeat-b-cont").on('click', function (e) {
      e.preventDefault();
      $("#repeat-book").addClass("bookingor-d-none");
      $("#second-book").addClass("bookingor-d-none");
      $("#customer-book").removeClass("bookingor-d-none");
      $("#backBtn").addClass("bookingor-d-none");
      $("#confirmBtn").addClass("bookingor-d-none");
      $("#payment").addClass("bookingor-d-none");
      $("#personalInfo").removeClass("bookingor-d-none");
      $("#nextBtn").removeClass("bookingor-d-none");
    });
    $("#book-ready-design-2").on('click', function () {
      var {
        employee,
        pickedTime
      } = initState;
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
      if (!times || !employees) {
        $("#picktimeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        $("#employeeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      } else if (
        times && employee
      ) {
        $(".bookingor-progress-bar-move").width("65%");
        $("#second-book").addClass("bookingor-d-none");
        $("#customer-book").removeClass("bookingor-d-none");
        $("#backBtn").addClass("bookingor-d-none");
        $("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
        $("#confirmBtn").addClass("bookingor-d-none");
        $("#payment").addClass("bookingor-d-none");
        $("#personalInfo").removeClass("bookingor-d-none");
        $("#nextBtn").removeClass("bookingor-d-none");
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
      if (!times || !employees) {
        $("#picktimeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        $("#employeeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      } else {
        $("#second-book").addClass("bookingor-d-none");
        $("#repeat-book").removeClass("bookingor-d-none");
        $("#backBtn").addClass("bookingor-d-none");
        $("#confirmBtn").addClass("bookingor-d-none");
        $("#payment").addClass("bookingor-d-none");
        $("#personalInfo").removeClass("bookingor-d-none");
        $("#nextBtn").removeClass("bookingor-d-none");
        $("#customer-book").addClass("bookingor-d-none");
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
      $(this).children().filter(".bookingor-active").attr("data-start-time") + " - " + $(this).children().attr("data-end-time");
    });
    $(document).on("click", "#custom-calendar .week .bookingor-day-container", function () {
      selectedDay = moment(this.dataset.date);
      $("#custom-calendar .week .bookingor-day-container.selected").removeClass("selected");
      $(this).addClass("selected");
    });
    let get_settings = {};

    /**
     * @function getSettingsData
     * @description Makes an AJAX call to retrieve settings from the server. Sets the following properties of the get_settings object:
     * - category_required: whether category selection is required
     * - active_staff: whether staff selection is required
     * - active_location: whether location selection is required
     * - price_decimals: the decimal point for price display
     */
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
          if (get_settings.active_location !== "on") {}
          if (get_settings.active_staff !== "on") {}
        }
      });
    }
    getSettingsData();
    var mainBook = $("#extra-show");
    $("#book-category-continue").on('click', function (e) {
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
        $("#main-book").addClass("bookingor-d-none");
        $("#bookingor-service-book").removeClass("bookingor-d-none");
        $("#selectedCat").text(selectedPickedCat);
        $("#pickedService").text(selectedPickedService);
        $("#selectedPrice").text(selectedPickedPrice);
      }
    });
    $("#back-category").on('click', function (e) {
      e.preventDefault();
      $(".bookingor-progress-bar-move").width("10%");
      $("#main-book").removeClass("bookingor-d-none");
      $("#bookingor-service-book").addClass("bookingor-d-none");
    });
    $("#back-employee").on('click', function (e) {
      e.preventDefault();
      $(".bookingor-progress-bar-move").width("25%");
      $("#second-book").addClass("bookingor-d-none");
      $("#bookingor-service-book").removeClass("bookingor-d-none");
    });
    $("#back-location-btn").on('click', function (e) {
      e.preventDefault();
      $(".bookingor-progress-bar-move").width("25%");
      $("#location-book").addClass("bookingor-d-none");
      $("#second-book").removeClass("bookingor-d-none");
      if (get_settings.active_staff !== "on") {
        $(this).parents("#location-book").addClass("bookingor-d-none");
        $(this).parents("#location-book").prev().removeClass("bookingor-d-none");
      }
    });
    $("#next-employee").on('click', function (e) {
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
      if (!employee.activeItem) {
        $("#employeeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      }
      if (employees) {
        $(".bookingor-progress-bar-move").width("35%");
        $("#second-book").addClass("bookingor-d-none");
        $("#location-book").removeClass("bookingor-d-none");
      }
      if (get_settings.active_location !== "on") {
        $(this).parents("#second-book").addClass("bookingor-d-none");
        $(this).parents("#second-book").next().removeClass("bookingor-d-none");
        $("#bookingor-service").addClass("bookingor-col-xl-8");
        $("#bookingor-staff").addClass("bookingor-col-xl-4");
      }
    });
    $("#bookingor-time-back-btn").on('click', function (e) {
      if (get_settings.active_location !== "on") {
        $(this).parents("#bookingor-pick-date-time-book").addClass("bookingor-d-none");
        $(this).parents("#bookingor-pick-date-time-book").prev().removeClass("bookingor-d-none");
      }
    });
    $("#next-location-btn").on('click', function (e) {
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
        $("#location-book").addClass("bookingor-d-none");
        $("#bookingor-pick-date-time-book").removeClass("bookingor-d-none");
      }
    });
    $("#ctBtn").on('click', function (e) {
      e.preventDefault();
      var {
        employee,
        categories,
        services,
        location,
        subcategories,
        extra,
      } = initState;
      var employeeList = $("#selectListEmployee-1 > ul");
      var selectEmployeeItem = employeeList.find("li");
      var employees = selectEmployeeItem.hasClass("bookingor-active");
      var locationList = $("#select-Location-1 > ul");
      var locationItem = locationList.find("li");
      var location = locationItem.hasClass("bookingor-active");
      $(".select_warning").each(function (index) {
        if ($(this).hasClass("d-flex")) {
          $(this).removeClass("d-flex").addClass("bookingor-d-none");
        }
      });
      if (mainBook.attr("data-extra-show") === "0") {
        mainBook.removeAttr("data-extra-show");
        $(".sub-price-extra").hide();
      }
      if (!services.activeItem || !employees || !location) {
        $("#serviceWarning").children().eq(0).removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        $("#locationWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        $("#employeeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      }
      if ($("#main-book").attr("data-extra-show") === "1" && !services.activeItem || !employees || !location) {
        $("#serviceWarning").children().eq(0).removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        $("#locationWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        $("#employeeWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
        return false
      }
      if ($("#main-book").attr("data-extra-show") === "1" && services.activeItem && employees && location) {
        $("#extra-show").addClass("side-nav-visible");
        return false
      } else if (repeatItem === 1) {}
      if (get_settings.active_staff !== "on") {
        $("#bookingor-service-book").addClass("bookingor-d-none");
        $("#location-book").removeClass("bookingor-d-none");
      } else {
        if (!categories.activeItem && get_settings.category_required === "on") {
          $("#categoryWarning").removeClass("bookingor-d-none").addClass("d-flex");
          $("#back-category").remove();
        } else if (services.activeItem && employees && location) {
          $(".bookingor-progress-bar-move").width("35%");
          selectedPickedService = getDataSet(services.activeItem).getService;
          selectedPickedPrice = getDataSet(services.activeItem).getServicePrice;
          $("#main-book").addClass("bookingor-d-none");
          $("#second-book").removeClass("bookingor-d-none");
          $("#pickedService").text(selectedPickedService);
          $("#selectedPrice").text(selectedPickedPrice);
        }
      }
    });
    $("#repeat-b-back").on('click', function (e) {
      e.preventDefault();
      if ($("#extra-show").attr("data-extra-show") === "1") {
        $("#extra-show").removeClass("bookingor-d-none");
        $("#repeat-book").addClass("bookingor-d-none");
      } else {
        $("#repeat-book").addClass("bookingor-d-none");
        $("#customer-book").removeClass("bookingor-d-none");
      }
    });
    $("#extra-btn-cont").on('click', function (e) {
      var {
        employee,
        categories,
        services,
        extra,
      } = initState;
      var extraSelecteds = $(".bookingor-full-extras").hasClass("bookingor-d-none");
      if (!extra.activeItem) {
        $("#extraWarning").removeClass("bookingor-d-none").addClass("bookingor-d-flex");
      }
      if ($("#repeat-book").attr("data-repeat") === "1") {
        $("#extra-show").addClass("bookingor-d-none");
        $("#repeat-book").removeClass("bookingor-d-none");
      } else {
        $("#extraWarning").addClass("bookingor-d-none")
        $("#extra-show").addClass("bookingor-d-none");
        $("#customer-book").removeClass("bookingor-d-none");
      }
    });
    $("#chk-validation").on('click', function (e) {
      $(".sub-price-extra").hide();
      $("#customer-book").removeClass("bookingor-d-none");
      e.preventDefault();
    });
    $("#second-b-back").on('click', function () {
      if ($(this).attr("data-extra-show") === 1) {
        $("#extra-show").addClass("side-nav-visible");
        $(".sub-price-extra").show();
      } else {
        $("#second-book").addClass("bookingor-d-none");
        $("#main-book").removeClass("bookingor-d-none");
      }
    });
    $(document).on("click", "#customer-back-main", function () {
      var extra = $("#extra-show").attr("data-extra-show");
      var repeats = $("#repeat-book").attr("data-repeat");

        $("#custom-popup").addClass('bookingor-d-none ');
      
    });
    $("#skip-recurring").on('click', function () {
      $("#repeat-book").addClass("bookingor-d-none");
      $("#extra-show").addClass("bookingor-d-none");
      $("#customer-book").removeClass("bookingor-d-none");
    })
    $(document).on("click", "#main-back-main", function () {
      var extra = $("#extra-show").attr("data-extra-show");
      var repeats = $("#repeat-book").attr("data-repeat");
      if (repeats === "1") {
        $("#repeat-book").removeClass("bookingor-d-none");
        $("#extra-show").addClass("bookingor-d-none");
        $("#customer-book").addClass("bookingor-d-none");
      }
      if (extra === "1") {
        $("#extra-show").addClass("bookingor-d-none");
        $("#repeat-book").addClass("bookingor-d-none");
        $("#customer-book").removeClass("bookingor-d-none");
      } else {

      }
    });
    $(document).on("click", "#customer-book-back", function () {
      $("#customer-payment").addClass("bookingor-d-none");
      $("#customer-book").removeClass("bookingor-d-none");
    });
    $("#backBtn").on('click', function () {
      $(this).addClass("bookingor-d-none");
      $("#confirmBtn").addClass("bookingor-d-none");
      $("#payment").addClass("bookingor-d-none");
      $("#personalInfo").removeClass("bookingor-d-none");
      $("#nextBtn").removeClass("bookingor-d-none");
    });
    $(document).on('click', '.plus-counter', function () {
      var currentValue = parseInt($(this).prev().val());
      var maxValue = parseInt($(this).prev().attr('max'));
      var newValue = Math.min(currentValue + 1, maxValue);
      $(this).prev().val(newValue);
      $(this).prev().attr('value', newValue);
    });
    $(document).on('click', '.minus-counter', function () {
      var $input = $(this).next();
      var value = parseInt($input.val()) - 1;
      $(this).next().attr('value', value);
      $input.val(value <= 0 ? 0 : value);
    });
    $('.s-adj').on('click', function () {
      $('.serach-sugg').show();
    });
    $(document).on('click', function (e) {
      var target = e.target;
      if (!$(target).is('.s-adj') && !$(target).parents().is('.s-adj')) {
        $('.serach-sugg').hide();
      }
    });
    $("#auto-srch-lc").on("keyup", function () {
      var value = $(this).val().toLowerCase();
      $(".sugg-show li ").filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });
    $(" .sugg-show li").on('click', function (e) {
      e.preventDefault();
      $("#auto-srch-lc").val($(this).find('.s-label').text());
      var selc = $(this).find('.s-label').text();
      var loc_id = $(this).find('.s-label').attr("data-location-id");
      if ($("input[name='select_location']").val() !== "") {
        $("input[name='select_location']").next().empty();
      }
      var a = $("#auto-srch-lc").val(selc);
      $("#auto-srch-lc").attr("data-get-location-id", loc_id);
    })
    $('#n-class').addClass('hidden');
    //end location
    $('.serv-auto').on('click', function () {
      $('.search-dropdown-show').show();
    });
    $(document).on('click', function (e) {
      var target = e.target;
      if (!$(target).is('.serv-auto') && !$(target).parents().is('.serv-auto')) {
        $('.search-dropdown-show').hide();
      }
    });
    $("#auto-services").on("keyup", function () {
      var value = $(this).val().toLowerCase();
      $(".sugg-show-serv li ").filter(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });
    $(" .sugg-show-serv li").on('click', function () {
      $("#auto-services").val($(this).find('.s-label').text());
    })
    $('#n-class').addClass('hidden');
    //end location
  });

  $(document).on("click", ".js-close-popup", function () {
    
    // reload page
    window.location.reload();
  });

})(jQuery);