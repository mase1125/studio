<patTemplate:tmpl name="posts" type="condition" conditionvar="edit">
<patTemplate:sub condition="__empty">
  <form name="form1" method="post" action="{U_POST_FORM}">
	  <tr>
            <td colspan="2" class="headertext"><strong>Subject</strong>: {P_SUBJECT}<br>
            <strong>Name</strong>: {P_NAME}<br>
            <strong>E-mail</strong>: {P_EMAIL}<br>
            <strong>Location</strong>: {P_LOCATION}<br>
            <strong>Homepage</strong>: <a href="{P_HOME_PAGE}" target="_blank">{P_HOME_PAGE}</a>
            </td>
          </tr>
          <tr>
            <td colspan="2" class="comment">
            <p><strong>Comment #{P_LINE_USER}</strong> (<span class="data">{P_DATE_TIME_READABLE}, IP {P_IP_ADDRESS}</span>): <br>
            {P_COMMENT}</p>
            <p>
            <input name="edit" type="submit" class="badmin" value="Edit">
            <input name="delete" type="submit" class="bdelete" value="Delete" onClick="return confirm('Are you sure you want to delete post #{P_LINE_USER}?');">
            <input name="ip_delete" type="submit" class="bdelete" value="Delete by IP" onClick="return confirm('Are you sure you want to delete ALL posts from IP {P_IP_ADDRESS}?');">
	    <input name="line" type="hidden" value="{P_LINE}">
	    <input name="uid" type="hidden" value="{P_UID}">
	    <input name="ip_address" type="hidden" value="{P_IP_ADDRESS}">
	    </p>
            </td>
          </tr>
  </form>
</patTemplate:sub>
<patTemplate:sub condition="yes">
  <form name="post" method="post" action="{U_POST_FORM}">
	  <tr>
            <td colspan="2" class="headertextpreview"><strong>Subject</strong>: {P_SUBJECT}<br>
            <strong>Name</strong>: {P_NAME}<br>
            <strong>E-mail</strong>: {P_EMAIL}<br>
            <strong>Location</strong>: {P_LOCATION}<br>
            <strong>Homepage</strong>: <a href="{P_HOME_PAGE}" target="_blank">{P_HOME_PAGE}</a>
            </td>
          </tr>
          <tr>
            <td colspan="2" class="commentpreview">
            <p><strong>Comment #{P_LINE_USER}</strong> (<span class="data">{P_DATE_TIME_READABLE}, IP {P_IP_ADDRESS}</span>): <br>
            {P_COMMENT}
	    </p>
            </td>
          </tr>
          <tr>
            <td class="categoryfieldpreview">Subject:</td>
            <td class="categoryfieldpreview">
            <input name="subject" type="text" class="fieldpreview" value="{F_SUBJECT}"></td>
          </tr>
          <tr>
            <td class="categoryfieldpreview">Name:</td>
            <td class="categoryfieldpreview">
            <input name="name" type="text" class="fieldpreview" value="{F_NAME}"></td>
          </tr>
          <tr>
            <td class="categoryfieldpreview">E-mail:</td>
            <td class="categoryfieldpreview">
            <input name="email" type="text" class="fieldpreview" value="{F_EMAIL}"></td>
          </tr>
          <tr>
            <td class="categoryfieldpreview">Location:</td>
            <td class="categoryfieldpreview">
            <input name="location" type="text" class="fieldpreview" value="{F_LOCATION}"></td>
          </tr>
          <tr>
            <td class="categoryfieldpreview">Homepage:</td>
            <td class="categoryfieldpreview">
            <input name="home_page" type="text" class="fieldpreview" value="{F_HOME_PAGE}"></td>
          </tr>
          <tr>
            <td class="categoryfieldpreview">Comment:</td>
            <td class="categoryfieldpreview">

<patTemplate:tmpl name="bbcode_enabled" type="condition" conditionvar="enabled">
<patTemplate:sub condition="1">
            <table width="400" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td>
                <input name="Submit" type="button" class="ubutton" value="u" onClick="bbfontstyle('[u]', '[/u]')">
                <input name="Submit" type="button" class="bbutton" value="B" onClick="bbfontstyle('[b]', '[/b]')">
                <input name="Submit" type="button" class="ibutton" value="i" onClick="bbfontstyle('[i]', '[/i]')">
                <input name="Submit" type="button" class="badmin" value="Code" onClick="bbfontstyle('[raw]', '[/raw]')">
                <input name="Submit" type="button" class="badmin" value="Url" onClick="bbfontstyle('[link]', '[/link]')"></td>
              </tr>
            </table>
</patTemplate:sub>
</patTemplate:tmpl>

            <textarea name="comment" class="areapreview">{F_COMMENT}</textarea></td>
          </tr>
          <tr>
            <td height="40" class="categoryfieldpreview">&nbsp;</td>
            <td class="categoryfieldpreview">
            <input name="preview" type="submit" class="badmin" value="Preview">
            <input name="post" type="submit" class="badmin" value="Post">
            <input name="cancel" type="submit" class="badmin" value="Cancel">
	    <input name="line" type="hidden" value="{F_LINE}">
	    <input name="uid" type="hidden" value="{F_UID}">
	    <input name="ip_address" type="hidden" value="{F_IP_ADDRESS}">
	    <input name="date_time" type="hidden" value="{F_DATE_TIME}">
	  </td>
          </tr>
  </form>
</patTemplate:sub>
</patTemplate:tmpl>