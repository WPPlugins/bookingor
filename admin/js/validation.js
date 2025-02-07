(function ($) {
  'use strict';
  $(document).ready(function ($) {
    var $ = jQuery.noConflict();
    $(".valid").on("click", function () {
      const $categorySelect = $("select[name='service_get_category_id']"),
        $serviceNameInput = $("input[name='service_name']"),
        $serviceCostInput = $("input[name='service_cost']"),
        categoryLabel = $categorySelect.parent().parent().prev().children("label").text(),
        serviceNameLabel = $serviceNameInput.parent().prev().children("label").text();
      if ($categorySelect.val() < 1 && $serviceNameInput.val() === "" && $serviceCostInput.val() === "") {
        $serviceNameInput.next().text(`Must Select a ${serviceNameLabel}`);
        $categorySelect.parent().next().text(`Must Select a ${categoryLabel}`);
        $(".adm-valid-tabs-txt").text("Price and Duration Missing");
        $(".adm-valid-tabs-txt").prev().addClass("adm-valid-tabs");
        return false;
      }
      if ($serviceCostInput.attr("disabled")) {
        $serviceNameInput.next().empty();
        $(".adm-valid-tabs-txt").prev().removeClass("adm-valid-tabs");
        return true;
      }
      if ($categorySelect.val() > 0 && $serviceNameInput.val() !== "" && $serviceCostInput.val() > 0) {
        $serviceNameInput.next().empty();
        $categorySelect.parent().next().empty();
        $(".adm-valid-tabs-txt").empty();
        $(".adm-valid-tabs-txt").prev().removeClass("adm-valid-tabs");
        return true;
      }
      if ($categorySelect.val() < 1) {
        $categorySelect.parent().next().text(`Must Select a ${categoryLabel}`);
        return false;
      }
      if ($serviceNameInput.val() === "") {
        $serviceNameInput.next().text(`Must Select a ${serviceNameLabel}`);
        return false;
      }
      if ($serviceCostInput.val() === "") {
        $(".adm-valid-tabs-txt").text("Price and Duration Missing");
        $(".adm-valid-tabs-txt").prev().addClass("adm-valid-tabs");
        return false;
      }
    });
  });
})(jQuery);