<patTemplate:tmpl name="forgot_pass_email">
This is a password retrieval email for your Guestbook.

Please use the following URL to log into your Guestbook Administration page:
{U_LOGIN_DIRECTLY}

You can copy and paste the above address in your browser, and you will be taken to the login page.
To complete the login, you need to enter your webmaster email address and to recognize the image code. Once you log in, you can change your password to a new one from the Config section.

The password retrieval request was made on {DATE} from the following IP address:
{IP_ADDRESS}

If you did not request this, you can disregard this message.
The above URL will expire in {HASH_TTL} hours.
</patTemplate:tmpl>