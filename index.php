<?php
use Xmf\Request;
use XoopsModules\Tadtools\SweetAlert;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;

/**
 * Tad Merge module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package    Tad Merge
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$GLOBALS['xoopsOption']['template_main'] = 'tad_merge_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
// 必須登入且具使用權限（檔案依 uid 存放，訪客無法使用）
if (!is_object($xoopsUser) || !Utility::power_chk('tad_merge', '1', $xoopsModule->mid())) {
    redirect_header('readme.php', 3, _MD_TADMERGE_NO_PERMISSION);
}
$uid = (int) $xoopsUser->uid();
$TadUpFiles = new TadUpFiles('tad_merge', "/{$uid}");
$TadDataCenter = new TadDataCenter('tad_merge');

/*-----------功能函數區----------*/

// 取得目前使用者自己的檔案（tag 為 data 或 temp），不是自己的或不存在則回傳空陣列
function get_my_file($files_sn, $tag = '')
{
    global $uid, $TadUpFiles;

    $files_sn = (int) $files_sn;
    if ($files_sn <= 0) {
        return [];
    }
    $file = $TadUpFiles->get_file($files_sn);
    if (empty($file[$files_sn])) {
        return [];
    }
    $file = $file[$files_sn];
    if ((int) $file['uid'] !== $uid || !in_array($file['tag'], ['data', 'temp'], true)) {
        return [];
    }
    if ('' !== $tag && $file['tag'] !== $tag) {
        return [];
    }

    return $file;
}

// 合併結果存放目錄（只由目前登入者 uid 與整數編號組成）
function get_down_dir($data_sn, $temp_sn = null)
{
    global $uid;
    $dir = XOOPS_ROOT_PATH . "/uploads/tad_merge/{$uid}/down_" . (int) $data_sn;
    if (null !== $temp_sn) {
        $dir .= '/' . (int) $temp_sn;
    }

    return $dir;
}

// 取得不含副檔名、可安全當作檔名的字串
function safe_file_body($filename)
{
    $filename = basename(str_replace('\\', '/', (string) $filename));
    $pos = mb_strrpos($filename, '.');
    $body = (false === $pos) ? $filename : mb_substr($filename, 0, $pos);
    $body = trim(preg_replace('/[\/\\\\:*?"<>|\x00-\x1F]+/u', '_', $body), " .");

    return '' === $body ? 'file' : $body;
}

// 列出合併結果目錄中的 .odt 檔
function get_merged_files($down_dir)
{
    $files = [];
    if (is_dir($down_dir)) {
        foreach (new DirectoryIterator($down_dir) as $f) {
            if ($f->isFile() && 'odt' === strtolower($f->getExtension())) {
                $files[] = $f->getFilename();
            }
        }
    }
    sort($files, SORT_NATURAL);

    return $files;
}

// 送出下載檔頭
function send_download_header($filename, $mimetype, $filesize)
{
    if (function_exists('mb_http_output')) {
        mb_http_output('pass');
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    $ascii = preg_replace('/[^\x20-\x7E]|["\\\\]/', '_', $filename);
    header('Expires: 0');
    header('Content-Type: ' . $mimetype);
    header('Content-Disposition: attachment; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
    header('Pragma: no-cache');
    header('Content-Transfer-Encoding: binary');
    header('Content-Length: ' . $filesize);
}

//
function upload_form()
{
    global $uid, $TadUpFiles, $xoopsTpl, $TadDataCenter;

    $token = $GLOBALS['xoopsSecurity']->createToken();
    $SweetAlert = new SweetAlert();
    $SweetAlert->render("del_file", "index.php?op=del_file&XOOPS_TOKEN_REQUEST={$token}&files_sn=", 'files_sn');

    // 列出目前用戶的上傳資料
    $data_file_arr = $my_data_files = [];
    $TadUpFiles->set_col('data', $uid);
    $data_files = $TadUpFiles->get_file();
    foreach ($data_files as $data_file_sn => $file) {
        // 取得用戶的資料陣列
        $data_file_arr[$data_file_sn] = $file['show_file_name'] . " ({$file['upload_date']})";

        $TadDataCenter->set_col('data_file_sn', $data_file_sn);
        $temp_file_sn_arr = $TadDataCenter->getData('temp_file_sn');
        $temp_files = [];
        foreach ($temp_file_sn_arr['temp_file_sn'] ?? [] as $temp_file_sn) {
            $f = get_my_file($temp_file_sn, 'temp');
            if (empty($f)) {
                continue;
            }
            $count = count(get_merged_files(get_down_dir($data_file_sn, $temp_file_sn)));
            $temp_files[] = [
                'files_sn' => (int) $temp_file_sn,
                'merge_to' => sprintf(_MD_TADMERGE_MERGER_MERGE_TO, $f['show_file_name'], $f['upload_date']),
                'count' => $count,
                'download_all' => sprintf(_MD_TADMERGE_MERGER_DOWNLOAD_ALL, $count),
            ];
        }
        $file['temp_files'] = $temp_files;
        $file['rowspan'] = max(1, count($temp_files));

        $my_data_files[$data_file_sn] = $file;
    }

    // 取得目前用戶的樣板陣列
    $TadUpFiles->set_col('temp', $uid);
    $temp_files = $TadUpFiles->get_file();
    $temp_file_arr = [];
    foreach ($temp_files as $files_sn => $file) {
        $temp_file_arr[$files_sn] = $file['show_file_name'] . " ({$file['upload_date']})";
    }
    $xoopsTpl->assign('my_data_files', $my_data_files);
    $xoopsTpl->assign('data_file_count_text', sprintf(_MD_TADMERGE_LIST_COUNT, count($my_data_files)));
    $xoopsTpl->assign('data_file_arr', $data_file_arr);
    $xoopsTpl->assign('temp_file_arr', $temp_file_arr);
    $xoopsTpl->assign('token_form', $GLOBALS['xoopsSecurity']->getTokenHTML());
    $xoopsTpl->assign('token', $token);
}

//
function upload($data_sn = 0, $temp_sn = 0)
{
    global $uid, $TadUpFiles, $TadDataCenter;

    $xlsx = Request::getArray('xlsx', [], 'FILES');
    $odt = Request::getArray('odt', [], 'FILES');

    $data_file_sn = 0;
    if (!empty($xlsx['name']) && UPLOAD_ERR_OK === (int) ($xlsx['error'] ?? UPLOAD_ERR_NO_FILE)) {
        $TadUpFiles->set_var('tag', 'data');
        $TadUpFiles->set_col('data', $uid);
        $data_file_sn = (int) $TadUpFiles->upload_one_file($xlsx['name'], $xlsx['tmp_name'], $xlsx['type'], $xlsx['size'], null, null, null, null, true, false, 'xlsx');
    } elseif (get_my_file($data_sn, 'data')) {
        $data_file_sn = (int) $data_sn;
    }

    $temp_file_sn = 0;
    if (!empty($odt['name']) && UPLOAD_ERR_OK === (int) ($odt['error'] ?? UPLOAD_ERR_NO_FILE)) {
        $TadUpFiles->set_var('tag', 'temp');
        $TadUpFiles->set_col('temp', $uid);
        $temp_file_sn = (int) $TadUpFiles->upload_one_file($odt['name'], $odt['tmp_name'], $odt['type'], $odt['size'], null, null, null, null, true, false, 'odt');
    } elseif (get_my_file($temp_sn, 'temp')) {
        $temp_file_sn = (int) $temp_sn;
    }

    // 資料檔與套印檔都要有才建立對應
    if (empty($data_file_sn) || empty($temp_file_sn)) {
        redirect_header('index.php', 3, _MD_TADMERGE_NEED_BOTH_FILES);
    }

    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_merge/{$uid}");
    Utility::mk_dir(get_down_dir($data_file_sn));
    Utility::mk_dir(get_down_dir($data_file_sn, $temp_file_sn));

    // 已綁定過的就不重複加入
    $TadDataCenter->set_col('data_file_sn', $data_file_sn);
    $exist = $TadDataCenter->getData('temp_file_sn');
    if (!in_array((string) $temp_file_sn, array_map('strval', $exist['temp_file_sn'] ?? []), true)) {
        $TadDataCenter->saveCustomData(['temp_file_sn' => [$temp_file_sn]], 'append');
    }
}

// 取得儲存格的文字值
function get_cell_text($sheet, $column, $row)
{
    $cell = $sheet->getCellByColumnAndRow($column, $row);
    if (PHPExcel_Shared_Date::isDateTime($cell) && is_numeric($cell->getValue())) {
        return PHPExcel_Shared_Date::ExcelToPHPObject($cell->getValue())->format('Y-m-d');
    }
    $value = $cell->getCalculatedValue();
    if ($value instanceof PHPExcel_RichText) {
        $value = $value->getPlainText();
    }

    return (string) $value;
}

// 合併
function merge($data_sn, $temp_sn)
{
    global $uid;

    $data_file = get_my_file($data_sn, 'data');
    $temp_file = get_my_file($temp_sn, 'temp');
    if (empty($data_file) || empty($temp_file)) {
        redirect_header('index.php', 3, _MD_TADMERGE_FILE_NOT_FOUND);
    }
    if (!class_exists('ZipArchive')) {
        redirect_header('index.php', 5, _MD_TADMERGE_NEED_ZIP);
    }

    // 只讀取範本中的 content.xml，不解壓整個檔案到網站目錄
    $zip = new ZipArchive();
    if (true !== $zip->open($temp_file['physical_file_path'])) {
        redirect_header('index.php', 3, _MD_TADMERGE_BAD_ODT);
    }
    $temp_xml = $zip->getFromName('content.xml');
    $zip->close();
    if (false === $temp_xml) {
        redirect_header('index.php', 3, _MD_TADMERGE_BAD_ODT);
    }

    $down_dir = get_down_dir($data_sn, $temp_sn);
    Utility::delete_directory($down_dir);
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_merge/{$uid}");
    Utility::mk_dir(dirname($down_dir));
    Utility::mk_dir($down_dir);

    require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/phpoffice/phpexcel/Classes/PHPExcel/IOFactory.php';
    $reader = PHPExcel_IOFactory::createReader('Excel2007');
    $PHPExcel = $reader->load($data_file['physical_file_path']);
    $sheet = $PHPExcel->getSheet(0); // 讀取第一個工作表(編號從 0 開始)
    $maxCell = $sheet->getHighestRowAndColumn();
    $highestRow = (int) $maxCell['row'];
    $zero_count = strlen((string) $highestRow);
    $columnNum = PHPExcel_Cell::columnIndexFromString($maxCell['column']); // 欄數（從 1 起算）

    // 讀出標題列，以便取代（值要做 XML 跳脫，避免 & < > 破壞 content.xml）
    $var = [];
    for ($column = 0; $column < $columnNum; $column++) {
        $title = trim(get_cell_text($sheet, $column, 1));
        if ('' !== $title) {
            $var[$column] = '{' . htmlspecialchars($title, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '}';
        }
    }

    $body = safe_file_body($temp_file['show_file_name']);
    for ($row = 2; $row <= $highestRow; $row++) {
        $val = [];
        foreach ($var as $column => $placeholder) {
            $val[$column] = htmlspecialchars(get_cell_text($sheet, $column, $row), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        }
        $new_xml = str_replace(array_values($var), array_values($val), $temp_xml);
        $i = sprintf("%0{$zero_count}d", $row);
        mk_odt($temp_file['physical_file_path'], "{$down_dir}/{$body}_{$i}.odt", $new_xml);
    }
    redirect_header('index.php', 3, _MD_TADMERGE_MERGER_COMPLETED);
}

// 複製範本並替換 content.xml，產生一份 odt（保留 mimetype 為第一個未壓縮項目）
function mk_odt($template, $to, $content_xml)
{
    if (!copy($template, $to)) {
        return false;
    }
    $zip = new ZipArchive();
    if (true !== $zip->open($to)) {
        return false;
    }
    $zip->addFromString('content.xml', $content_xml);

    return $zip->close();
}

// 全部下載（打包成 zip 直接送出，不留在公開目錄）
function download_all($data_sn, $temp_sn)
{
    global $uid;

    $temp_file = get_my_file($temp_sn, 'temp');
    if (empty($temp_file) || !get_my_file($data_sn, 'data')) {
        redirect_header('index.php', 3, _MD_TADMERGE_FILE_NOT_FOUND);
    }
    if (!class_exists('ZipArchive')) {
        redirect_header('index.php', 5, _MD_TADMERGE_NEED_ZIP);
    }
    $down_dir = get_down_dir($data_sn, $temp_sn);
    $files = get_merged_files($down_dir);
    if (empty($files)) {
        redirect_header('index.php', 3, _MD_TADMERGE_FILE_NOT_FOUND);
    }

    $tmp_file = tempnam(sys_get_temp_dir(), 'tadmerge');
    $zip = new ZipArchive();
    if (false === $tmp_file || true !== $zip->open($tmp_file, ZipArchive::OVERWRITE)) {
        redirect_header('index.php', 3, _MD_TADMERGE_FILE_NOT_FOUND);
    }
    foreach ($files as $file) {
        $zip->addFile("{$down_dir}/{$file}", $file);
    }
    $zip->close();

    $zip_name = _MD_TADMERGE_MERGED . '_' . safe_file_body($temp_file['show_file_name']) . '.zip';
    send_download_header($zip_name, 'application/zip', filesize($tmp_file));
    readfile($tmp_file);
    unlink($tmp_file);
    exit;
}

function del_file($files_sn)
{
    global $TadUpFiles, $xoopsDB, $uid;

    // 只能刪除自己的檔案
    $file = get_my_file($files_sn);
    if (empty($file)) {
        redirect_header('index.php', 3, _MD_TADMERGE_FILE_NOT_FOUND);
    }
    $files_sn = (int) $files_sn;
    if ('data' === $file['tag']) {
        Utility::delete_directory(get_down_dir($files_sn));
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_merge_data_center') . "`
        WHERE `col_name`= 'data_file_sn' AND `col_sn`= '{$files_sn}'";
    } else {
        // 舊版留下的解壓暫存目錄
        Utility::delete_directory(XOOPS_ROOT_PATH . "/uploads/tad_merge/{$uid}/temp_{$files_sn}");
        // 刪除各資料檔下對應此套印檔的合併結果
        foreach (glob(XOOPS_ROOT_PATH . "/uploads/tad_merge/{$uid}/down_*/{$files_sn}", GLOB_ONLYDIR) ?: [] as $dir) {
            Utility::delete_directory($dir);
        }
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_merge_data_center') . "`
        WHERE `data_name`= 'temp_file_sn' AND `data_value`= '{$files_sn}'";
    }
    $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__);
    $TadUpFiles->del_files($files_sn);
}

function list_file($data_sn, $temp_sn)
{
    // AJAX 片段輸出，關閉除錯訊息以免混入清單
    if (isset($GLOBALS['xoopsLogger']) && is_object($GLOBALS['xoopsLogger'])) {
        $GLOBALS['xoopsLogger']->activated = false;
    }
    $data_sn = (int) $data_sn;
    $temp_sn = (int) $temp_sn;
    $html = '';
    foreach (get_merged_files(get_down_dir($data_sn, $temp_sn)) as $file) {
        $url = "index.php?op=download&data_sn={$data_sn}&temp_sn={$temp_sn}&file=" . rawurlencode($file);
        $html .= '<li><a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"><i class="fa fa-file-arrow-down" aria-hidden="true"></i> ' . htmlspecialchars($file, ENT_QUOTES, 'UTF-8') . '</a></li>';
    }
    if ('' !== $html) {
        $html = '<ul class="tm-file-list">' . $html . '</ul>';
    }
    header('Content-Type: text/html; charset=UTF-8');
    echo $html;
    exit;
}

function download($data_sn, $temp_sn, $file)
{
    // 只取檔名並確認確實存在於自己的合併結果目錄中，防止路徑穿越
    $file = basename(str_replace('\\', '/', (string) $file));
    $down_dir = get_down_dir($data_sn, $temp_sn);
    if ('' === $file || !in_array($file, get_merged_files($down_dir), true)) {
        redirect_header('index.php', 3, _MD_TADMERGE_FILE_NOT_FOUND);
    }
    $file_dir = "{$down_dir}/{$file}";

    send_download_header($file, 'application/vnd.oasis.opendocument.text', filesize($file_dir));
    set_time_limit(0);
    readfile($file_dir);
    exit;
}

/*-----------變數過濾----------*/
$op = Request::getString('op');
$files_sn = Request::getInt('files_sn');
$data_sn = Request::getInt('data_sn');
$temp_sn = Request::getInt('temp_sn');
$file = Request::getString('file');

/*-----------執行動作判斷區----------*/
switch ($op) {
    case 'merge':
        merge($data_sn, $temp_sn);
        exit;

    case 'upload':
        if (!$GLOBALS['xoopsSecurity']->check()) {
            redirect_header('index.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        upload($data_sn, $temp_sn);
        header("location:index.php");
        exit;

    case 'del_file':
        if (!$GLOBALS['xoopsSecurity']->check(true, Request::getString('XOOPS_TOKEN_REQUEST', '', 'GET'))) {
            redirect_header('index.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        del_file($files_sn);
        header("location:index.php");
        exit;

    case 'download_all':
        download_all($data_sn, $temp_sn);
        exit;

    case 'download':
        download($data_sn, $temp_sn, $file);
        exit;

    case 'list_file':
        list_file($data_sn, $temp_sn);
        exit;

    default:
        upload_form();
        $op = 'upload_form';
        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
$xoTheme->addStylesheet('modules/tad_merge/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
require_once XOOPS_ROOT_PATH . '/footer.php';
