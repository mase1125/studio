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
<patTemplate:tmpl name="message" type="condition" conditionvar="id">
<patTemplate:sub condition="1">
          <tr align="center">
            <td height="30" colspan="2" class="updateok">Information Updated Succesfully!</td>
          </tr>
</patTemplate:sub>
<patTemplate:sub condition="2">
          <tr align="center">
            <td height="30" colspan="2" class="updateerror">Error, Please check the red fields!</td>
          </tr>
</patTemplate:sub>
<patTemplate:sub condition="3">
          <tr align="center">
            <td height="30" colspan="2" class="updateerror">Error, unable to perform the operation!</td>
          </tr>
</patTemplate:sub>
<patTemplate:sub condition="4">
          <tr align="center">
            <td height="30" colspan="2" class="updateok">The Guestbook version was updated successfully!</td>
          </tr>
</patTemplate:sub>
</patTemplate:tmpl>
<patTemplate:tmpl name="not_installed_2" visibility="hidden">
          <tr>
            <td colspan="2" class="updateerror">
	    The installation is not yet completed!<br>
	    Please click on &quot;Config&quot;, review the configuration settings and confirm with the button &quot;Update&quot;.
	    </td>
          </tr>
</patTemplate:tmpl>
          <tr>
            <td colspan="2" class="category">Database Options (these options can be changed only upon installation)</td>
          </tr>
<patTemplate:tmpl name="fields_length">
          <tr>
            <td width="50%" class="categoryfield{INPUT_NAME_ERROR}">{INPUT_NAME_ERROR_STAR}{FIELD} Length:</td>
            <td width="50%" class="categoryfield">
            <input name="{INPUT_NAME}" type="{TYPE}" class="generalfield" value="{LENGTH}">{HARD_LENGTH}</td>
          </tr>
</patTemplate:tmpl>
          <tr>
            <td class="categoryfield">BB Code enabled:</td>
            <td class="categoryfield">
            <input name="c_bbcode" type="{BB_HIDDEN}" class="radio" value="1"{C_BBCODE_1}> 
            {BB_YES}
            <input name="c_bbcode" type="{BB_HIDDEN}" class="radio" value="0"{C_BBCODE_0}> 
            {BB_NO}
	    {BB_VALUE}</td>
          </tr>
<patTemplate:tmpl name="not_installed_3" visibility="hidden">
<patTemplate:link src="buttons" />
</patTemplate:tmpl>
          <tr>
            <td colspan="2" class="category">Graphic Code Protection </td>
          </tr>
          <tr>
            <td class="categoryfield">Enabled:</td>
            <td class="categoryfield">
            <input name="c_code_image_enabled" type="radio" class="radio" value="1"{C_CODE_IMAGE_ENABLED_1}> 
            Yes
            <input name="c_code_image_enabled" type="radio" class="radio" value="radiobutton"{C_CODE_IMAGE_ENABLED_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">JavaScript Protection:</td>
            <td class="categoryfield">
            <input name="c_code_image_javascript" type="radio" class="radio" value="1"{C_CODE_IMAGE_JAVASCRIPT_1}> 
            Yes
            <input name="c_code_image_javascript" type="radio" class="radio" value="0"{C_CODE_IMAGE_JAVASCRIPT_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Password Pattern (Regular Expression, Only Upper-case): </td>
            <td class="categoryfield">
            <input name="c_pass_pattern" type="text" class="passpatternfield" value="{C_PASS_PATTERN}" id="passpatt">&nbsp;&nbsp;&nbsp;
			<a href="#" onclick="javascript:document.getElementById('passpatt').value='[1234567890]'; return false;">[numbers]</a> 
			<a href="#" onclick="javascript:document.getElementById('passpatt').value='[ABCEFHKLMNPRTUVWXYZ]'; return false;">[letters]</a> 
			<a href="#" onclick="javascript:document.getElementById('passpatt').value='[23456789ABCEFHKLMNPRTUVWXYZ]'; return false;">[mixed]</a></td>
          </tr>
          <tr>
            <td class="categoryfield{C_PASS_LENGTH_ERROR}">{C_PASS_LENGTH_ERROR_STAR}Password Length:</td>
            <td class="categoryfield">
            <input name="c_pass_length" type="text" class="generalfield" value="{C_PASS_LENGTH}"></td>
          </tr>
          <tr>
            <td class="categoryfield{C_CODE_IMAGE_HEIGHT_ERROR}">{C_CODE_IMAGE_HEIGHT_ERROR_STAR}Image Height in Pixels:</td>
            <td class="categoryfield">
            <input name="c_code_image_height" type="text" class="generalfield" value="{C_CODE_IMAGE_HEIGHT}"></td>
          </tr>
          <tr>
            <td class="categoryfield">Image Polygons:</td>
            <td class="categoryfield">
            <input name="fl_polygons" type="radio" class="radio" value="1"{FL_POLYGONS_1}> 
            Yes
            <input name="fl_polygons" type="radio" class="radio" value="0"{FL_POLYGONS_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Image Dots:</td>
            <td class="categoryfield">
            <input name="fl_dots" type="radio" class="radio" value="1"{FL_DOTS_1}> 
            Yes
            <input name="fl_dots" type="radio" class="radio" value="0"{FL_DOTS_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Image Lines:</td>
            <td class="categoryfield">
            <input name="fl_lines" type="radio" class="radio" value="1"{FL_LINES_1}> 
            Yes
            <input name="fl_lines" type="radio" class="radio" value="0"{FL_LINES_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Image Random XY:</td>
            <td class="categoryfield">
            <input name="fl_random_xy" type="radio" class="radio" value="1"{FL_RANDOM_XY_1}> 
            Yes
            <input name="fl_random_xy" type="radio" class="radio" value="0"{FL_RANDOM_XY_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Image Bigger Text:</td>
            <td class="categoryfield">
            <input name="fl_bigger" type="radio" class="radio" value="1"{FL_BIGGER_1}> 
            Yes
            <input name="fl_bigger" type="radio" class="radio" value="0"{FL_BIGGER_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Image Text Color:</td>
            <td class="categoryfield">
            <input name="fl_color" type="radio" class="radio" value="1"{FL_COLOR_1}> 
            Yes
            <input name="fl_color" type="radio" class="radio" value="0"{FL_COLOR_0}> 
            No</td>
          </tr>
<patTemplate:tmpl name="buttons">
          <tr>
            <td class="categoryupdatefield">Update</td>
            <td class="categoryfield">
            <input name="update" type="submit" class="badmin" value="Update">
            <input name="cancel" type="submit" class="badmin" value="Cancel"></td>
          </tr>
</patTemplate:tmpl>
          <tr>
            <td colspan="2" class="category">Required Fields</td>
          </tr>
<patTemplate:tmpl name="fields_req" type="condition" conditionvar="INPUT_NAME">
<patTemplate:sub condition="__default">
          <tr>
            <td class="categoryfield">{FIELD} Field:</td>
            <td class="categoryfield">
            <input name="{INPUT_NAME}" type="radio" class="radio" value="1"{CHECKED_1}> 
            Yes
            <input name="{INPUT_NAME}" type="radio" class="radio" value="0"{CHECKED_0}> 
            No</td>
          </tr>
</patTemplate:sub>
<patTemplate:sub condition="r_email">
          <tr>
            <td class="categoryfield">E-mail Field: </td>
            <td class="categoryfield">
            <input name="r_email" type="radio" class="radio" value="1"{CHECKED_1}> 
            Yes
            <input name="r_email" type="radio" class="radio" value="0"{CHECKED_0}> 
            No
            <input name="r_email" type="radio" class="radio" value="2"{CHECKED_2}> 
            Yes, also validate e-mail </td>
          </tr>
</patTemplate:sub>
</patTemplate:tmpl>
<patTemplate:link src="buttons" />
          <tr>
            <td colspan="2" class="category">IP Ban and Bad Words Filters</td>
          </tr>
          <tr>
            <td class="categoryfield">Manage Bad Word Filter: </td>
            <td class="categoryfield">
            <input name="manage_bad" type="submit" class="badmin" value="Ok"></td>
          </tr>
          <tr>
            <td class="categoryfield">Manage IP Ban Filter:</td>
            <td class="categoryfield">
            <input name="manage_ip" type="submit" class="badmin" value="Ok"></td>
          </tr>
          <tr>
            <td colspan="2" class="category">Posts Entries</td>
          </tr>
          <tr>
            <td class="categoryfield{C_ENTRIES_PER_PAGE_ERROR}">{C_ENTRIES_PER_PAGE_ERROR_STAR}Entries Per Page: </td>
            <td class="categoryfield">
            <input name="c_entries_per_page" type="text" class="generalfield" value="{C_ENTRIES_PER_PAGE}"></td>
          </tr>
          <tr>
            <td class="categoryfield">Last Posted Entries at the Top of the Page: </td>
            <td class="categoryfield">
            <input name="c_page_lifo" type="radio" class="radio" value="1"{C_PAGE_LIFO_1}> 
            Yes
            <input name="c_page_lifo" type="radio" class="radio" value="0"{C_PAGE_LIFO_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Date/time format (PHP date() format): </td>
            <td class="categoryfield">
            <input name="c_date_format" type="text" class="mailfield" value="{C_DATE_FORMAT}"></td>
          </tr>
          <tr>
            <td class="categoryfield">Show a "Thank You" Page on New Post: </td>
            <td class="categoryfield">
            <input name="c_thank_you" type="radio" class="radio" value="1"{C_THANK_YOU_1}> 
            Yes
            <input name="c_thank_you" type="radio" class="radio" value="0"{C_THANK_YOU_0}> 
            No</td>
          </tr>
          <tr>
            <td class="categoryfield">Encoding:</td>
            <td class="categoryfield">
	      <select name="c_mail_encoding" class="mailfield">
<patTemplate:tmpl name="encodings">
                <option  value="{C_MAIL_ENCODING}"{C_MAIL_ENCODING_SELECTED}>{C_MAIL_ENCODING_DESC}</option>
</patTemplate:tmpl>
              </select>
	    </td>
          </tr>
<patTemplate:link src="buttons" />
          <tr>
            <td colspan="2" class="category">E-Mail Options</td>
          </tr>
          <tr>
            <td class="categoryfield">Send an E-Mail on New Post: </td>
            <td class="categoryfield">
            <input name="c_mail_on_post" type="radio" class="radio" value="1"{C_MAIL_ON_POST_1}> 
            Enable
            <input name="c_mail_on_post" type="radio" class="radio" value="0"{C_MAIL_ON_POST_0}> 
            Disable </td>
          </tr>
          <tr>
            <td class="categoryfield{C_MAIL_FROM_ERROR}">{C_MAIL_FROM_ERROR_STAR}From Address: </td>
            <td class="categoryfield">
            <input name="c_mail_from" type="text" class="mailfield" value="{C_MAIL_FROM}"></td>
          </tr>
          <tr>
            <td class="categoryfield">Subject:</td>
            <td class="categoryfield">
            <input name="c_mail_subject" type="text" class="mailfield" value="{C_MAIL_SUBJECT}"></td>
          </tr>
<patTemplate:link src="buttons" />
          <tr>
            <td colspan="2" class="category">Webmaster Options </td>
          </tr>
          <tr>
            <td class="categoryfield{C_ADMIN_EMAIL_ERROR}">{C_ADMIN_EMAIL_ERROR_STAR}Webmaster E-Mail: </td>
            <td class="categoryfield">
            <input name="c_admin_email" type="text" class="mailfield" value="{C_ADMIN_EMAIL}"></td>
          </tr>
          <tr>
            <td class="categoryfield{C_ADMIN_PASS_ERROR}">{C_ADMIN_PASS_ERROR_STAR}New Webmaster Password: </td>
            <td class="categoryfield">
            <input name="pass_1" type="password" class="mailfield"></td>
          </tr>
          <tr>
            <td class="categoryfield{C_ADMIN_PASS_ERROR}">{C_ADMIN_PASS_ERROR_STAR}Confirm the New Password: </td>
            <td class="categoryfield">
            <input name="pass_2" type="password" class="mailfield"></td>
          </tr>
          <tr>
            <td class="categoryfield">Remind me for new versions: </td>
            <td class="categoryfield">
            <input name="c_update_remind" type="radio" class="radio" value="1"{C_UPDATE_REMIND_1}> Yes
            <input name="c_update_remind" type="radio" class="radio" value="0"{C_UPDATE_REMIND_0}> No
          </td>
          </tr>
<patTemplate:link src="buttons" />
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