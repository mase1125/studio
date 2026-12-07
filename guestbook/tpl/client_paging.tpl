          <tr>
            <td align="center" class="downnavigation">
<patTemplate:tmpl name="prev_page_cond" type="simplecondition" requiredvars="PAGE_PREV_URL">
	      <a href="{PAGE_FIRST_URL}">&laquo;&laquo; First</a> |
	      <a href="{PAGE_PREV_URL}">&laquo; Prev</a> |
</patTemplate:tmpl>

<patTemplate:tmpl name="page_link_cond" type="condition" conditionvar="page_url">
<patTemplate:sub condition="__default">
	      <a href="{PAGE_URL}">{PAGE_NUMBER}</a> |
</patTemplate:sub>
<patTemplate:sub condition="__empty">
              <span class="naviactive">{PAGE_NUMBER}</span> |
</patTemplate:sub>
</patTemplate:tmpl>

<patTemplate:tmpl name="next_page_cond" type="simplecondition" requiredvars="PAGE_NEXT_URL">
	      <a href="{PAGE_NEXT_URL}">Next &raquo;</a> |
	      <a href="{PAGE_LAST_URL}">Last &raquo;&raquo;</a>
</patTemplate:tmpl>
	    </td>
          </tr>