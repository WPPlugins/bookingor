(function ($) {
  'use strict';

  $(document).ready(function ($) {
    var $ = jQuery.noConflict();
    /**
     * Handles the category status functionality. If the button is 'tcn_category_draft'
     * it sets the category status to 0, else it sets it to 1.
     *
     * @return void
     */
    function categoryStatus() {
      if ($(this).attr('name') === 'tcn_category_draft') {
        $("input[name='tcn_category_status']").val('0');
      } else {
        $("input[name='tcn_category_status']").val('1');
      }
    }
    var select = $("#add-sub-category-select2").select2({
      tags: true,
      theme: "classic",
      dropdownParent: $("#categoryModal"),
      multiple: true,
      placeholder: "Add by Comma eg: Book, New book, ",
      tokenSeparators: [',', 'enter']
    });
    var select = $("#add-select-category");
    var optionsToAdd = [];
    loadMultipleTags(select, optionsToAdd);
    /**
     * Loads the given newTags into the given select2Element.
     *
     * It iterates over the newTags array and creates a new Option for each tag.
     * The new Option is then appended to the select2Element.
     * Finally, the val of the select2Element is set to the newTags array and a change event is triggered.
     *
     * @param {Object} select2Element The select2Element to load the tags into.
     * @param {Array} newTags The array of tags to be loaded into the select2Element.
     */
    function loadMultipleTags(select2Element, newTags) {
      $.each(newTags, function (i, item) {
        var newOption = new Option(item, item, false, false);
        select2Element.append(newOption);
      });
      select2Element.val(newTags);
      select2Element.trigger('change');
    }
    // show model on click
    $(".shw-bkdrp").on("click", function () {
      if ($('body').hasClass("modal-open")) {
        $('body').addClass("bookingor");
      } else {
        $('body').removeClass("bookingor");
      }
    });
    /**
     * Handles the form submission for adding a new category
     */
    function CategoryInsert(e) {
      e.preventDefault();
      var postData = $(this).serialize();
      postData += '&action=bp_add_category';
     postData += '&nonce=' +TCN_BIND.nonce;

    
      $.post({
        url: TCN_BIND.GET_URL,
        data: postData,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            $.toast({
              text: res.message,
              icon: 'success',
              position: 'top-right',
            })
            $('#categoryModal').modal('hide');
            $('#bp-add-category')[0].reset();
            location.replace("./admin.php?page=bookingor-category");
          } else {
            $.toast({
              text: res.message,
              icon: 'error',
              position: 'top-right',
            })
          }
        }
      });
    }
    /**
     * Handles the event when the user clicks on the edit button on the category list
     */
    function CategoryGet(e) {
      e.preventDefault();
      var dataId = $(this).attr('data-id');
    
      $.post(TCN_BIND.GET_URL + "?action=bp_get_category", {
        category_id: dataId,
      }, function (result) {
        cache: false
        $('#bp-update-category')[0].reset();
        $('#category-name-update').val(result[0].category_name);
        $('#category-update-ids').val(result[0].category_id);
        $('#category-icon-update-id').val(result[0].icon);
        var attachment = new wp.media.model.Attachment.get(result[0].icon);
        attachment.fetch({
          success: function (att) {
            if (_.contains(['png', 'jpg', 'gif', 'jpeg'], att.get('subtype'))) {
              $('#bkinz-category-icon-update').attr("src", att.attributes.url);
            }
          }
        });
        if ($("#category-icon-update-id").val() == "") {
          $('#category-icon-update-id').val(attachment.id);
        } else {
          $('#does-SubCategory-update').attr('checked', false);
          $(".upd").text("No");
          $(".shw-sub-lb").hide();
          $('#update-category-select2').empty();
          $('#update-category-select2').val("").trigger('change');
        }
      }, 'json');
    }
    $("#update-category-select2").select2({
      tags: true,
      theme: "classic",
      dropdownParent: $("#editModal"),
      type: "text",
      allowClear: true,
      multiple: true,
      "language": {
        "noResults": function () {
          return 'Update Subcategory';
        }
      },
      placeholder: "Add by Comma eg: Book, New book, ",
      tokenSeparators: [',']
    });
    /**
     * Handles the event when the user clicks on the delete button on the category list
     */
    function categoryDelete(e) {
      e.preventDefault();
      var dataId = $(this).attr('data-id');
      var deleteData = 'action=bp_delete_category&id=' + dataId ;
      deleteData += '&nonce=' + TCN_BIND.nonce;
    
      $.post({
        url: TCN_BIND.GET_URL,
        data: deleteData,
        dataType: 'json',
        success: function (res) {
          if (res.status === 'success') {
            $.toast({
              text: res.message,
              icon: 'success',
              position: 'top-right',
            });
            location.replace("./admin.php?page=bookingor-category");
          } else {
            $.toast({
              text: res.message,
              icon: 'error',
              position: 'top-right',
            })
          }
        },
      });
    }
    /**
     * Handles the event when the user submits the edit category form
     *
     */
    function CategoryUpdate(e) {
      e.preventDefault();
      var postData = $(this).serialize();
      postData += '&action=bp_update_category';
            postData += '&nonce=' +TCN_BIND.nonce;

    
      $.post({
        url: TCN_BIND.GET_URL,
        data: postData,
        dataType: 'json',
        success: function (res) {
          $('#editModal').modal('hide');
          if (res.status === 'success') {
            $.toast({
              text: res.message,
              icon: 'success',
              position: 'top-right',
            });
            location.replace("./admin.php?page=bookingor-category");
          } else {
            $.toast({
              text: res.message,
              icon: 'error',
              position: 'top-right',
            });
          }
        },
      });
    }
    $(".shw-sub-lb").hide();
    $("#added-sub-container").hide();
    $("#example").on('click', '.bp-category-view-update', CategoryGet);
    $('#bp-add-category').on("submit", CategoryInsert);
    $('#bp-update-category').on("submit", CategoryUpdate);
    $('.bp-delete-category').on("click", categoryDelete);
    $('.bkinz-status').on("click", categoryStatus);
  });

})(jQuery);