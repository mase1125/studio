<patTemplate:tmpl name="login">

<patTemplate:comment>
  Please pay attention that the names of the templates CANNOT be changed!
</patTemplate:comment>

<patTemplate:tmpl name="header" src="admin_header.tpl" parse="on" />

<patTemplate:tmpl name="banned" src="admin_banned.tpl" parse="on" visibility="hidden" />

<patTemplate:tmpl name="form" src="admin_login_form.tpl" parse="on" visibility="hidden" />

<patTemplate:tmpl name="forgot" src="admin_login_forgot_pass.tpl" parse="on" visibility="hidden" />
<patTemplate:tmpl name="cookies_step1" src="admin_login_cookies1.tpl" parse="on" visibility="hidden" />
<patTemplate:tmpl name="cookies_step2" src="admin_login_cookies2.tpl" parse="on" visibility="hidden" />

<patTemplate:tmpl name="footer" src="admin_footer.tpl" parse="on" />

</patTemplate:tmpl>