<div align="center">
    <table width="750" border="0" cellpadding="0" cellspacing="0" class="space">
      <tr>
        <td>
        <table width="100%" border="0" cellpadding="0" cellspacing="0" class="border">

          <tr>
            <td colspan="2" class="head">{TITLE}</td>
          </tr>

          <tr>
            <td class="navigation" width="250"><span class="active">Admin</span> |
            <a href="?mode=7&act=1" title="Configuration">Config</a> |
            <a href="http://faq.suresupport.com/scripts/gb/" target="_blank" title="Frequently Asked Questions">FAQ</a> |
            <a href="?mode=7&act=2" title="Logout">Logout</a></td>

            <td align="right" class="navigation">
<patTemplate:tmpl name="paging" src="admin_paging.tpl" parse="on" visibility="hidden" />
	    </td>
          </tr>
<patTemplate:tmpl name="post_update" visibility="hidden">
          <tr>
            <td colspan="2" class="updateok">Post Updated!</td>
          </tr>
</patTemplate:tmpl>
<patTemplate:tmpl name="not_installed_1" visibility="hidden">
          <tr>
            <td colspan="2" class="updateerror">
	    The installation is not yet completed!<br>
	    Please click on &quot;Config&quot;, review the configuration settings and confirm with the button &quot;Update&quot;.
	    </td>
          </tr>
</patTemplate:tmpl>

<patTemplate:tmpl name="posts_include" src="admin_comment.tpl" parse="on" visibility="hidden" />

<patTemplate:tmpl name="down_navigation" visibility="visible">
          <tr align="right">
            <td align="left" class="downnavigation"><span class="active">Admin</span> 
            | <a href="?mode=7&act=1" title="Configuration">Config</a> |
            <a href="http://faq.suresupport.com/scripts/gb/" target="_blank" title="Frequently Asked Questions">FAQ</a> |
            <a href="?mode=7&act=2" title="Logout">Logout</a></td>

            <td class="downnavigation">
<patTemplate:link src="paging" />
            </td>
          </tr>
</patTemplate:tmpl>

        </table>
        </td>
      </tr>
    </table>
</div>