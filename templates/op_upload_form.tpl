<script type="text/javascript">
    $(document).ready(function(){
        $('.view').click(function(){
            var temp_sn=$(this).data('temp_sn');
            var data_sn=$(this).data('data_sn');
            var $btn=$(this);
            $('#display-' + data_sn + '-' + temp_sn).toggle(0, function() {
                $btn.attr('aria-expanded', $(this).is(':visible') ? 'true' : 'false');
                $.post("index.php", {op:'list_file', data_sn: data_sn, temp_sn: temp_sn },
                function(data) {
                    $('#list-' + data_sn + '-' + temp_sn).html(data);
                });
            });
        });
    });
</script>

<div class="tm-page-head">
    <h2 class="tm-title"><{$smarty.const._MD_TADMERGE_INDEX}></h2>
    <p class="tm-lead"><{$smarty.const._MD_TADMERGE_INDEX_LEAD}></p>
</div>

<form action="index.php" method="post" enctype="multipart/form-data" class="tm-panel">
    <div class="row g-3">
        <div class="col-lg-6">
            <section class="tm-step" aria-labelledby="tm-step-data">
                <h3 class="tm-step-title" id="tm-step-data"><span class="tm-step-no" aria-hidden="true">1</span><{$smarty.const._MD_TADMERGE_STEP_DATA}></h3>
                <label for="xlsx" class="form-label"><{$smarty.const._MD_TADMERGE_MERGER_UPLOAD_XLSX}></label>
                <input type="file" name="xlsx" id="xlsx" accept=".xlsx" class="form-control">
                <{if $data_file_arr|default:false}>
                    <label for="data_sn" class="form-label mt-3"><{$smarty.const._MD_TADMERGE_MERGER_SELECT_EXISTING_DATA_FILE}></label>
                    <select name="data_sn" id="data_sn" class="form-select">
                        <option value=""></option>
                        <{foreach from=$data_file_arr key=data_files_sn item=filename}>
                            <option value="<{$data_files_sn|escape}>"><{$filename|escape}></option>
                        <{/foreach}>
                    </select>
                <{/if}>
            </section>
        </div>
        <div class="col-lg-6">
            <section class="tm-step" aria-labelledby="tm-step-tpl">
                <h3 class="tm-step-title" id="tm-step-tpl"><span class="tm-step-no" aria-hidden="true">2</span><{$smarty.const._MD_TADMERGE_STEP_TPL}></h3>
                <label for="odt" class="form-label"><{$smarty.const._MD_TADMERGE_MERGER_UPLOAD_ODT}></label>
                <input type="file" name="odt" id="odt" accept=".odt" class="form-control">
                <{if $temp_file_arr|default:false}>
                    <label for="temp_sn" class="form-label mt-3"><{$smarty.const._MD_TADMERGE_MERGER_SELECT_EXISTING_TPL_FILE}></label>
                    <select name="temp_sn" id="temp_sn" class="form-select">
                        <option value=""></option>
                        <{foreach from=$temp_file_arr key=temp_files_sn item=filename}>
                            <option value="<{$temp_files_sn|escape}>"><{$filename|escape}></option>
                        <{/foreach}>
                    </select>
                <{/if}>
            </section>
        </div>
    </div>
    <div class="tm-actions">
        <{$token_form|default:''}>
        <button type="submit" class="btn btn-primary" name="op" value="upload"><i class="fa fa-file-import" aria-hidden="true"></i> <{$smarty.const._MD_TADMERGE_MERGE}></button>
    </div>
</form>

<{if $my_data_files|default:false}>
    <div class="tm-list-head">
        <h3 class="tm-list-title"><{$smarty.const._MD_TADMERGE_LIST_TITLE}></h3>
        <span class="badge tm-count"><{$data_file_count_text|escape}></span>
    </div>
    <div class="table-responsive">
        <table class="table tm-table">
            <thead>
                <tr>
                    <th scope="col"><{$smarty.const._MD_TADMERGE_MERGER_XLSX_FILE}></th>
                    <th scope="col"><{$smarty.const._MD_TADMERGE_MERGER_TPL_FILE}></th>
                    <th scope="col"><{$smarty.const._TAD_FUNCTION}></th>
                </tr>
            </thead>
            <tbody>
            <{foreach from=$my_data_files key=data_files_sn item=file}>
                <{if $file.temp_files}>
                    <{foreach from=$file.temp_files item=temp_file name=foo}>
                        <tr>
                            <{if $smarty.foreach.foo.iteration==1}>
                                <td rowspan="<{$file.rowspan|escape}>" class="tm-data-cell">
                                    <div class="tm-file">
                                        <button type="button" onclick="del_file(<{$data_files_sn|escape}>)" class="btn btn-link text-danger tm-del" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>" aria-label="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>"><i class="fa fa-trash-can" aria-hidden="true"></i></button>
                                        <span>
                                            <i class="fa fa-file-excel tm-file-icon" aria-hidden="true"></i> <{$file.show_file_name|escape}>
                                            <small class="tm-date"><{$file.upload_date|escape}></small>
                                        </span>
                                    </div>
                                </td>
                            <{/if}>
                            <td>
                                <div class="tm-file">
                                    <button type="button" onclick="del_file(<{$temp_file.files_sn|escape}>)" class="btn btn-link text-danger tm-del" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TADMERGE_MERGER_DEL_TEMP}>" aria-label="<{$smarty.const._MD_TADMERGE_MERGER_DEL_TEMP}>"><i class="fa fa-trash-can" aria-hidden="true"></i></button>
                                    <span><i class="fa fa-file-lines tm-file-icon" aria-hidden="true"></i> <{$temp_file.merge_to|escape}></span>
                                </div>
                            </td>
                            <td>
                                <div class="tm-btns">
                                    <a href="index.php?op=merge&amp;data_sn=<{$data_files_sn|escape}>&amp;temp_sn=<{$temp_file.files_sn|escape}>" class="btn btn-sm btn-success"><i class="fa fa-play" aria-hidden="true"></i> <{if $temp_file.count > 0}><{$smarty.const._MD_TADMERGE_MERGER_REMERGE}><{else}><{$smarty.const._MD_TADMERGE_MERGER_RUN}><{/if}></a>
                                    <{if $temp_file.count > 0}>
                                        <a href="index.php?op=download_all&amp;data_sn=<{$data_files_sn|escape}>&amp;temp_sn=<{$temp_file.files_sn|escape}>" class="btn btn-sm btn-info"><i class="fa fa-download" aria-hidden="true"></i> <{$temp_file.download_all|escape}></a>
                                        <button type="button" id="view-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" data-data_sn="<{$data_files_sn|escape}>" data-temp_sn="<{$temp_file.files_sn|escape}>" aria-controls="display-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" aria-expanded="false" class="btn btn-sm btn-outline-dark view"><i class="fa fa-magnifying-glass" aria-hidden="true"></i> <{$smarty.const._MD_TADMERGE_MERGER_VIEW}></button>
                                    <{/if}>
                                </div>
                                <div id="display-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" class="tm-merged" style="display:none;">
                                    <div id="list-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" aria-live="polite"></div>
                                </div>
                            </td>
                        </tr>
                    <{/foreach}>
                <{else}>
                    <tr>
                        <td class="tm-data-cell">
                            <div class="tm-file">
                                <button type="button" onclick="del_file(<{$data_files_sn|escape}>)" class="btn btn-link text-danger tm-del" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>" aria-label="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>"><i class="fa fa-trash-can" aria-hidden="true"></i></button>
                                <span>
                                    <i class="fa fa-file-excel tm-file-icon" aria-hidden="true"></i> <{$file.show_file_name|escape}>
                                    <small class="tm-date"><{$file.upload_date|escape}></small>
                                </span>
                            </div>
                        </td>
                        <td class="tm-muted"><{$smarty.const._MD_TADMERGE_NO_TPL}></td>
                        <td></td>
                    </tr>
                <{/if}>
            <{/foreach}>
            </tbody>
        </table>
    </div>
<{/if}>
