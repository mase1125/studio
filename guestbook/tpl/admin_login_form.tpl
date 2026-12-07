<div align="center">
  <form name="form1" method="post" action="?mode=6">
    <table width="350" border="0" cellpadding="0" cellspacing="0" class="space">
      <tr>
        <td>
        <table width="100%" border="0" cellpadding="0" cellspacing="0" class="border">
          <tr>
            <td colspan="3" class="head">Guestbook Administration - Login Page
            </td>
          </tr>
          <patTemplate:tmpl name="error" src="admin_login_form_error.tpl" parse="on" visibility="hidden" />
          <tr>
            <td width="31%" class="logintd">E-mail:</td>
            <td colspan="2" align="left" class="logintd">
            <input name="email" type="text" value="{EMAIL_STRING}" class="loginfield"></td>
          </tr>
          <tr align="right">
            <td align="left" class="logintd">Password:</td>
            <td colspan="2" align="left" class="logintd">
            <input name="password" type="password" value="{PASS_STRING}" class="loginfield"></td>
          </tr>
          <tr align="right">
            <td align="left" class="logintd">Enter Code: </td>
            <td width="27%" align="left" class="logintd">
            <input name="code" type="text" class="loginfieldcode"></td>
            <td width="42%" align="left" class="logintd">
            <img src="{U_SECURITY_IMG}"></td>
          </tr>
          <tr align="center">
            <td height="30" colspan="3">
            <input name="Submit" type="submit" class="badmin" value="Login">
            </td>
          </tr>
        </table>
        </td>
      </tr>
    </table>
    <p class="littletext">
    | <a href="?mode=6&act=1">Forgot Password?</a>
    | <a href="?mode=6&act=2&step=1">Check Cookies</a>
    | <a href="?mode=1">Back to Guestbook</a> |
    </p>

    <input type="hidden" name="form_submit" value="1">
    <input type="hidden" name="hash" value="{HASH}">
    <input type="hidden" name="passh" value="{PASS_H}">
    <input type="hidden" name="passm" value="{PASS_M}">
  </form>
</div>