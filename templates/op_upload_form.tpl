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

<form action="index.php" method="post" enctype='multipart/form-data'>
    <div class="form-group row mb-3">
        <label for="xlsx" class="col-sm-3 col-form-label text-right text-end"><{$smarty.const._MD_TADMERGE_MERGER_UPLOAD_XLSX}></label>
        <div class="col-sm-3">
            <input type="file" name="xlsx" id="xlsx" accept=".xlsx" class="form-control">
        </div>
        <{if $data_file_arr|default:false}>
                <label for="data_sn" class="col-sm-2 col-form-label text-right text-end"><{$smarty.const._MD_TADMERGE_MERGER_SELECT_EXISTING_DATA_FILE}></label>
                <div class="col-sm-4">
                    <select name="data_sn" id="data_sn" class="form-control form-select">
                        <option value=""></option>
                        <{foreach from=$data_file_arr key=data_files_sn item=filename}>
                            <option value="<{$data_files_sn|escape}>"><{$filename|escape}></option>
                        <{/foreach}>
                    </select>
                </div>
        <{/if}>
    </div>
    <div class="form-group row mb-3">
        <label for="odt" class="col-sm-3 col-form-label text-right text-end"><{$smarty.const._MD_TADMERGE_MERGER_UPLOAD_ODT}></label>
        <div class="col-sm-3">
            <input type="file" name="odt" id="odt" accept=".odt" class="form-control">
        </div>
        <{if $temp_file_arr|default:false}>
                <label for="temp_sn" class="col-sm-2 col-form-label text-right text-end"><{$smarty.const._MD_TADMERGE_MERGER_SELECT_EXISTING_TPL_FILE}></label>
                <div class="col-sm-4">
                    <select name="temp_sn" id="temp_sn" class="form-control form-select">
                        <option value=""></option>
                        <{foreach from=$temp_file_arr key=temp_files_sn item=filename}>
                            <option value="<{$temp_files_sn|escape}>"><{$filename|escape}></option>
                        <{/foreach}>
                    </select>
                </div>
        <{/if}>
    </div>
    <div class="form-group row mb-3">
        <div class="offset-sm-3 col-sm-9">
            <{$token_form|default:''}>
            <button type="submit" class="btn btn-primary" name="op" value="upload"><{$smarty.const._MD_TADMERGE_MERGE}></button>
        </div>
    </div>
</form>

<{if $my_data_files|default:false}>
    <table class="table table-bordered" >
        <thead>
            <tr class="bg-light">
                <th scope="col" class="c"><{$smarty.const._MD_TADMERGE_MERGER_XLSX_FILE}></th>
                <th scope="col" class="c"><{$smarty.const._MD_TADMERGE_MERGER_TPL_FILE}></th>
                <th scope="col" class="c"><{$smarty.const._TAD_FUNCTION}></th>
            </tr>
        </thead>
        <tbody>
        <{foreach from=$my_data_files key=data_files_sn item=file}>
            <{if $file.temp_files}>
                <{foreach from=$file.temp_files item=temp_file name=foo}>
                    <tr>
                        <{if $smarty.foreach.foo.iteration==1}>
                            <td rowspan="<{$file.rowspan|escape}>">
                                <button type="button" onclick="del_file(<{$data_files_sn|escape}>)" class="btn btn-link p-0 text-danger" data-toggle="tooltip" title="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>" aria-label="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>"><i class="fa fa-times" aria-hidden="true"></i></button>
                                <{$file.show_file_name|escape}> (<{$file.upload_date|escape}>)
                            </td>
                        <{/if}>
                        <td>
                            <button type="button" onclick="del_file(<{$temp_file.files_sn|escape}>)" class="btn btn-link p-0 text-danger" data-toggle="tooltip" title="<{$smarty.const._MD_TADMERGE_MERGER_DEL_TEMP}>" aria-label="<{$smarty.const._MD_TADMERGE_MERGER_DEL_TEMP}>"><i class="fa fa-times" aria-hidden="true"></i></button> <{$temp_file.merge_to|escape}>
                        </td>
                        <td>
                            <a href="index.php?op=merge&amp;data_sn=<{$data_files_sn|escape}>&amp;temp_sn=<{$temp_file.files_sn|escape}>" class="btn btn-sm btn-success"><i class="fa fa-play" aria-hidden="true"></i> <{if $temp_file.count > 0}><{$smarty.const._MD_TADMERGE_MERGER_REMERGE}><{else}><{$smarty.const._MD_TADMERGE_MERGER_RUN}><{/if}></a>
                            <{if $temp_file.count > 0}>
                                <a href="index.php?op=download_all&amp;data_sn=<{$data_files_sn|escape}>&amp;temp_sn=<{$temp_file.files_sn|escape}>" class="btn btn-sm btn-info"><i class="fa fa-download" aria-hidden="true"></i> <{$temp_file.download_all|escape}></a>
                                <button type="button" id="view-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" data-data_sn="<{$data_files_sn|escape}>" data-temp_sn="<{$temp_file.files_sn|escape}>" aria-controls="display-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" aria-expanded="false" class="btn btn-sm btn-warning view"><i class="fa fa-magnifying-glass" aria-hidden="true"></i> <{$smarty.const._MD_TADMERGE_MERGER_VIEW}></button>
                            <{/if}>
                            <div id="display-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" style="display:none;">
                                <div id="list-<{$data_files_sn|escape}>-<{$temp_file.files_sn|escape}>" aria-live="polite"></div>
                            </div>
                        </td>
                    </tr>
                <{/foreach}>
            <{else}>
                <tr>
                    <td>
                        <button type="button" onclick="del_file(<{$data_files_sn|escape}>)" class="btn btn-link p-0 text-danger" data-toggle="tooltip" title="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>" aria-label="<{$smarty.const._MD_TADMERGE_MERGER_DEL_DATA}>"><i class="fa fa-times" aria-hidden="true"></i></button>
                        <{$file.show_file_name|escape}> (<{$file.upload_date|escape}>)
                    </td>
                    <td></td>
                    <td></td>
                </tr>
            <{/if}>
        <{/foreach}>
        </tbody>
    </table>
<{/if}>
