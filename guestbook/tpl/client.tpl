<patTemplate:tmpl name="client">

<patTemplate:comment>
  Please pay attention that the names of the templates CANNOT be changed!
</patTemplate:comment>

<patTemplate:tmpl name="header" src="client_header.tpl" parse="on" />

<patTemplate:tmpl name="banned" src="client_banned.tpl" parse="on" />

<patTemplate:tmpl name="thanks">
  <patTemplate:tmpl name="thanks_header"  src="client_thanks_header.tpl" parse="on" />
  <patTemplate:tmpl name="thanks_preview" src="client_comment.tpl" parse="on" />
  <patTemplate:tmpl name="thanks_footer"  src="client_thanks_footer.tpl" parse="on" />
</patTemplate:tmpl>

<patTemplate:tmpl name="paging" src="client_paging.tpl" parse="on" />

<patTemplate:tmpl name="thanks_short" src="client_thanks_short.tpl" parse="on" />

<patTemplate:tmpl name="form_lifo">
  <patTemplate:tmpl name="form_container">
    <patTemplate:tmpl name="error" src="client_error.tpl" parse="on" />
    <patTemplate:tmpl name="preview" src="client_comment.tpl" parse="on" />
    <patTemplate:tmpl name="form" src="client_form.tpl" parse="on" />
  </patTemplate:tmpl>
</patTemplate:tmpl>

<patTemplate:tmpl name="posts" src="client_comment.tpl" parse="on" />

<patTemplate:tmpl name="form_fifo">
  <patTemplate:link src="form_container" />
</patTemplate:tmpl>

<patTemplate:link src="paging" />

<patTemplate:tmpl name="footer" src="client_footer.tpl" parse="on" />

</patTemplate:tmpl>