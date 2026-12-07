<div align="center">
  <form name="form1" method="post" action="{U_POST_FORM}">
    <table width="750" border="0" cellpadding="0" cellspacing="0" class="space">
      <tr>
        <td>
        <table width="100%" border="0" cellpadding="0" cellspacing="0" class="border">
          <tr>
            <td colspan="2" class="head">{TITLE}</td>
          </tr>
          <tr align="right">
            <td colspan="2" align="left" class="navigation">
            <a href="?mode=7&act=0" title="Administration">Admin</a> |
            <span class="active">Config</span> |
            <a href="http://faq.suresupport.com/scripts/gb/" target="_blank" title="Frequently Asked Questions">FAQ</a> |
            <a href="?mode=7&act=2" title="Log Out">Logout</a></td>
          </tr>
<patTemplate:tmpl name="l_message" type="condition" conditionvar="id">
<patTemplate:sub condition="1">
          <tr align="center">
            <td height="30" colspan="2" class="updateok">Information Updated Succesfully!</td>
          </tr>
</patTemplate:sub>
</patTemplate:tmpl>
          <tr>
            <td class="category">{HINT}</td>
          </tr>
          <tr align="center">
            <td height="30" class="updateok">
            <textarea name="entries" class="badwordarea">{TEXT}</textarea></td>
          </tr>
          <tr>
            <td align="center" class="categoryupdatefield">
            <input name="submit_{INT_MODE}" type="submit" class="badmin" value="Save">
<patTemplate:comment>
  Put a hidden field and when the form is submitted, $act=3 will be invoked.
</patTemplate:comment>
	    <input name="manage_{INT_MODE}" type="hidden" value="1">
            <input name="cancel" type="submit" class="badmin" value="Back">
            </td>
          </tr>
          <tr align="right">
            <td colspan="2" align="left" class="downnavigation">
            <a href="?mode=7&act=0" title="Administration">Admin</a> |
            <span class="active">Config</span> |
            <a href="http://faq.suresupport.com/scripts/gb/" target="_blank" title="Frequently Asked Questions">FAQ</a> |
            <a href="?mode=7&act=2" title="Log Out">Logout</a></td>
          </tr>
        </table>
        </td>
      </tr>
    </table>
  </form>
</div>