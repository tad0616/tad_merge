<?php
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

xoops_loadLanguage('main', 'tadtools');

define('_MD_TADMERGE_NO_PERMISSION', '您沒有使用權限喔～');
define('_MD_TADMERGE_MERGER_COMPLETED', '合併完成');
define('_MD_TADMERGE_MERGED', '已合併');
define('_MD_TADMERGE_MERGER_UPLOAD_XLSX', '請上傳一個 .xlsx 檔（資料檔）');
define('_MD_TADMERGE_MERGER_SELECT_EXISTING_DATA_FILE', '或選擇既有資料檔');
define('_MD_TADMERGE_MERGER_UPLOAD_ODT', '請上傳一個 .odt 檔（套印檔）');
define('_MD_TADMERGE_MERGER_SELECT_EXISTING_TPL_FILE', '或選擇既有套印檔');
define('_MD_TADMERGE_MERGE', '將上傳（或選擇）的資料檔與套印檔進行資料合併');
define('_MD_TADMERGE_MERGER_XLSX_FILE', '資料來源');
define('_MD_TADMERGE_MERGER_TPL_FILE', '套用檔');
define('_MD_TADMERGE_MERGER_MERGE_TO', '套到「%s (%s)」中');
define('_MD_TADMERGE_MERGER_DOWNLOAD_ALL', '全部下載（%s 個檔）');
define('_MD_TADMERGE_MERGER_REMERGE', '重新合併');
define('_MD_TADMERGE_MERGER_RUN', '執行合併');
define('_MD_TADMERGE_MERGER_VIEW', '查看');
define('_MD_TADMERGE_MERGER_README', '使用說明');
define('_MD_TADMERGE_MERGER_DEL_TEMP', '刪除套印檔（不會刪除對應的資料檔）');
define('_MD_TADMERGE_MERGER_DEL_DATA', '刪除資料檔（不會刪除對應的套印檔）');
define('_MD_TADMERGE_INDEX', '合併套印');
define('_MD_TADMERGE_NEED_BOTH_FILES', '請同時上傳（或選擇）資料檔與套印檔');
define('_MD_TADMERGE_FILE_NOT_FOUND', '找不到指定的檔案');
define('_MD_TADMERGE_NEED_ZIP', '主機未啟用 PHP zip 擴充功能，無法進行合併');
define('_MD_TADMERGE_BAD_ODT', '套印檔不是有效的 odt 檔');
define('_MD_TADMERGE_README_TITLE', '合併套印使用說明');
define('_MD_TADMERGE_README_NEED_FILES', '要合併，至少要有兩個檔：');
define('_MD_TADMERGE_README_DATA_FILE', '資料檔（例如學生名單），目前僅支援 Excel 的 xlsx 格式。');
define('_MD_TADMERGE_README_TPL_FILE', '套印檔（用來列印用），目前僅支援 odt 格式（建議用 LibreOffice 或 OpenOffice.org 製作）。');
define('_MD_TADMERGE_README_VARS', '試算表的第一列會變成變數名稱，例如圖上的：%1$s、%2$s，在套印檔中，就可以用 %3$s、%4$s 這樣的方式來套印');
define('_MD_TADMERGE_README_COL1', '模組名稱');
define('_MD_TADMERGE_README_COL2', '作者');
define('_MD_TADMERGE_README_BIND', '可同時上傳資料檔及套印檔，如此會自動進行綁定。');
define('_MD_TADMERGE_README_ONE_DATA_MANY_TPL', '同一個資料檔，可以套用到多個的odt檔案（例如：同一份學生資料可以套用到不同的獎狀或證書上）');
define('_MD_TADMERGE_README_ONE_TPL_MANY_DATA', '同一個樣板檔，也可以套用到不同的資料檔上（例如：同一個成績單套印檔可以用在不同學年的學生資料上）');
define('_MD_TADMERGE_README_IMG_ALT', '試算表第一列欄位名稱與套印檔中 {欄位名稱} 對應的示意圖');
define('_MD_TADMERGE_INDEX_LEAD', '上傳 Excel 資料檔與 odt 套印檔，系統會依資料檔的每一列產生一份套印好的文件。');
define('_MD_TADMERGE_STEP_DATA', '資料檔');
define('_MD_TADMERGE_STEP_TPL', '套印檔');
define('_MD_TADMERGE_LIST_TITLE', '我的合併作業');
define('_MD_TADMERGE_LIST_COUNT', '共 %s 個資料檔');
define('_MD_TADMERGE_NO_TPL', '尚未綁定套印檔');
