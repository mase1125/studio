  <form name="post" method="post" action="{U_POST_FORM}" onSubmit="return fieldCheck(this)">
          <tr>
            <td class="comment">
            <table width="100%" border="0" cellspacing="0">
<patTemplate:tmpl name="form_dislpay_star_warning">
              <tr align="center">
                <td colspan="2" class="note">Please note that fields marked with * are required. </td>
              </tr>
</patTemplate:tmpl>

              <tr>
<patTemplate:tmpl name="subject_field_cond" type="condition" conditionvar="empty">
<patTemplate:sub condition="yes">
                <td class="posterror">* Subject:</td>
</patTemplate:sub>
<patTemplate:sub condition="__empty">
                <td class="fieldtext">Subject{SUBJECT_STAR}:</td>
</patTemplate:sub>
</patTemplate:tmpl>
                <td width="400" align="right" class="fieldtext">
                <input name="subject" type="text" class="mainfield" value="{F_SUBJECT}" maxlength="{F_SUBJECT_LENGTH}"></td>
              </tr>

              <tr>
<patTemplate:tmpl name="name_field_cond" type="condition" conditionvar="empty">
<patTemplate:sub condition="yes">
                <td class="posterror">* Name:</td>
</patTemplate:sub>
<patTemplate:sub condition="__empty">
                <td class="fieldtext">Name{NAME_STAR}:</td>
</patTemplate:sub>
</patTemplate:tmpl>
                <td width="400" align="right" class="fieldtext">
                <input name="name" type="text" class="mainfield" value="{F_NAME}"  maxlength="{F_NAME_LENGTH}"></td>
              </tr>

              <tr>
<patTemplate:tmpl name="email_field_cond" type="condition" conditionvar="empty">
<patTemplate:sub condition="yes">
                <td class="posterror">* E-mail:</td>
</patTemplate:sub>
<patTemplate:sub condition="__empty">
                <td class="fieldtext">E-mail{EMAIL_STAR}:</td>
</patTemplate:sub>
</patTemplate:tmpl>
                <td width="400" align="right" class="fieldtext">
                <input name="email" type="text" class="mainfield" value="{F_EMAIL}"  maxlength="{F_EMAIL_LENGTH}"></td>
              </tr>
	      
              <tr>
<patTemplate:tmpl name="location_field_cond" type="condition" conditionvar="empty">
<patTemplate:sub condition="yes">
                <td class="posterror">* Location:</td>
</patTemplate:sub>
<patTemplate:sub condition="__empty">
                <td class="fieldtext">Location{LOCATION_STAR}:</td>
</patTemplate:sub>
</patTemplate:tmpl>
                <td width="400" align="right" class="fieldtext">
                <input name="location" type="text" class="mainfield" value="{F_LOCATION}"  maxlength="{F_LOCATION_LENGTH}"></td>
              </tr>
	      
              <tr>
<patTemplate:tmpl name="home_page_field_cond" type="condition" conditionvar="empty">
<patTemplate:sub condition="yes">
                <td class="posterror">* Homepage:</td>
</patTemplate:sub>
<patTemplate:sub condition="__empty">
                <td class="fieldtext">Homepage{HOME_PAGE_STAR}:</td>
</patTemplate:sub>
</patTemplate:tmpl>
                <td width="400" align="right" class="fieldtext">
                <input name="home_page" type="text" class="mainfield" value="{F_HOME_PAGE}"  maxlength="{F_HOME_PAGE_LENGTH}"></td>
              </tr>

	      <tr>
<patTemplate:tmpl name="comment_field_cond" type="condition" conditionvar="empty">
<patTemplate:sub condition="yes">
                <td class="posterror">* Comment:</td>
</patTemplate:sub>
<patTemplate:sub condition="__empty">
                <td class="fieldtext">Comment{COMMENT_STAR}:</td>
</patTemplate:sub>
</patTemplate:tmpl>
                <td align="right" class="fieldtext">
<patTemplate:tmpl name="bbcode_enabled" type="condition" conditionvar="enabled">
<patTemplate:sub condition="1">
                <table width="400" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td>
                    <input name="Submit" type="button" class="ubutton" value="u" onClick="bbfontstyle('[u]', '[/u]')" onMouseOver="document.post.helpbox.value = '{L_U}'">
                    <input name="Submit" type="button" class="bbutton" value="B" onClick="bbfontstyle('[b]', '[/b]')" onMouseOver="document.post.helpbox.value = '{L_B}'">
                    <input name="Submit" type="button" class="ibutton" value="i" onClick="bbfontstyle('[i]', '[/i]')" onMouseOver="document.post.helpbox.value = '{L_I}'">
                    <input name="Submit" type="button" class="cbutton" value="Code" onClick="bbfontstyle('[raw]', '[/raw]')" onMouseOver="document.post.helpbox.value = '{L_RAW}'">
                    <input name="Submit" type="button" class="urlbutton" value="Url" onClick="bbfontstyle('[link]', '[/link]')" onMouseOver="document.post.helpbox.value = '{L_LINK}'"></td>
                  </tr>
                  <tr>
                    <td class="bbcomment">
                    <input type="text" name="helpbox" class="helpline" value="Hint: You can apply styles to a selected part of text as well" />
                    </td>
                  </tr>
                </table>
</patTemplate:sub>
</patTemplate:tmpl>
                <textarea name="comment" class="area">{F_COMMENT}</textarea></td>
              </tr>


              <tr>
<patTemplate:tmpl name="image_code_enabled" type="condition" conditionvar="enabled">

<patTemplate:sub condition="1">
                <td class="fieldcode">
                <img src="{U_SECURITY_IMG}"></td>
                <td align="left" class="fieldcode">
  <patTemplate:tmpl name="image_code_field_cond" type="condition" conditionvar="empty">
  <patTemplate:sub condition="yes">
                <input name="code" type="text" class="codefielderror" value="Enter Code" onFocus="javascript: if (this.value == 'Enter Code') this.value=''; this.style.color = 'black'">
  </patTemplate:sub>
  <patTemplate:sub condition="__empty">
                <input name="code" type="text" class="codefield" value="Enter Code" onFocus="javascript: if (this.value == 'Enter Code') this.value=''; this.style.color = 'black'">
  </patTemplate:sub>
  </patTemplate:tmpl>
</patTemplate:sub>

<patTemplate:sub condition="__empty">
                <td class="fieldcode">
                &nbsp;</td>
                <td align="left" class="fieldcode">
</patTemplate:sub>

</patTemplate:tmpl>
                <input name="submit"  type="submit" class="pobutton" value="Post">
                <input name="preview" type="submit" class="pobutton" value="Preview"></td>

                <input type="hidden" name="form_submit" value="1">
                <input type="hidden" name="hash" value="{HASH}">
              </tr>
            </table>
            </td>
          </tr>
  </form>