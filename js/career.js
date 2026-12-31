$(function() {

	// Get the form.
	var form = $('#career-form');

	// Get the messages div.
	var formMessages = $('#career-messages');

	// The mailer may answer with plain text or with {"message": "..."}.
	function messageText(response) {
		try {
			return JSON.parse(response).message || response;
		} catch (e) {
			return response;
		}
	}

	// Set up an event listener for the career form.
	$(form).submit(function(e) {
		// Stop the browser from submitting the form.
		e.preventDefault();

		// Serialize the form data.
		var formData = $(form).serialize();

		// Submit the form using AJAX.
		$.ajax({
			type: 'POST',
			url: $(form).attr('action'),
			data: formData
		})
		.done(function(response) {
			// Make sure that the formMessages div has the 'success' class.
			$(formMessages).removeClass('error');
			$(formMessages).addClass('success');

			// Set the message text.
			$(formMessages).text(messageText(response));

			// Clear the form.
			$('#career-name').val('');
			$('#career-email').val('');
			$('#career-phone').val('');
		})
		.fail(function(data) {
			// Make sure that the formMessages div has the 'error' class.
			$(formMessages).removeClass('success');
			$(formMessages).addClass('error');

			// Set the message text.
			if (data.responseText !== '') {
				$(formMessages).text(messageText(data.responseText));
			} else {
				$(formMessages).text('Oops! An error occured and your message could not be sent.');
			}
		});

	});

});
