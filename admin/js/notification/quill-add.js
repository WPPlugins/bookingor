'use strict';
var toolbarOptions = [
    ['bold', 'italic', 'underline', ],
]
var Editors = ['#customer_email_approved_text', '#customer_email_pending_text', '#customer_email_rejected_text', '#customer_email_canceled_text', '#customer_email_rescheduled_text', '#customer_email_next_day_reminder_text', '#customer_email_follow_up_text',
    '#employee_email_approved_text', '#employee_email_pending_text', '#employee_email_rejected_text', '#employee_email_canceled_text', '#employee_email_rescheduled_text', '#employee_email_next_day_reminder_text', '#employee_email_follow_up_text',
];
for (var k = 0; k < Editors.length; k++) {
    var editorId = Editors[k];
    var quillElement = document.querySelector(editorId);
    if (quillElement) {
        var quill = new Quill(quillElement, {
            theme: 'snow',
            modules: {
                toolbar: toolbarOptions,
                keyboard: {
                    bindings: {
                        tab: false
                    }
                }
            },
        });
    } else {
        console.error("Invalid Quill container:", editorId);
    }
}