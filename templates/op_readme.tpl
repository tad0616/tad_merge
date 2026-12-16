<div class="tm-page-head">
    <h2 class="tm-title"><{$smarty.const._MD_TADMERGE_README_TITLE}></h2>
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="tm-panel tm-readme">
            <ol class="tm-readme-list">
                <li><{$smarty.const._MD_TADMERGE_README_NEED_FILES}>
                    <ul>
                        <li><i class="fa fa-file-excel tm-file-icon" aria-hidden="true"></i> <{$smarty.const._MD_TADMERGE_README_DATA_FILE}></li>
                        <li><i class="fa fa-file-lines tm-file-icon" aria-hidden="true"></i> <{$smarty.const._MD_TADMERGE_README_TPL_FILE}></li>
                    </ul>
                </li>
                <li><{$readme_vars_tip|default:''}></li>
                <li><{$smarty.const._MD_TADMERGE_README_BIND}></li>
                <li><{$smarty.const._MD_TADMERGE_README_ONE_DATA_MANY_TPL}></li>
                <li><{$smarty.const._MD_TADMERGE_README_ONE_TPL_MANY_DATA}></li>
            </ol>
        </div>
    </div>
    <div class="col-lg-6">
        <figure class="tm-figure">
            <img src="images/readme.png" alt="<{$smarty.const._MD_TADMERGE_README_IMG_ALT}>" class="img-fluid">
        </figure>
    </div>
</div>
