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

define('_MD_TADMERGE_NO_PERMISSION', 'You don\'t have permission to use it~');
define('_MD_TADMERGE_MERGER_COMPLETED', 'Merge complete');
define('_MD_TADMERGE_MERGER_UPLOAD_XLSX', 'Please upload a .xlsx file (data file)');
define('_MD_TADMERGE_MERGER_SELECT_EXISTING_DATA_FILE', 'or select an existing data file');
define('_MD_TADMERGE_MERGER_UPLOAD_ODT', 'Please upload a .odt file (overprint file)');
define('_MD_TADMERGE_MERGER_SELECT_EXISTING_TPL_FILE', 'or select an existing overprint file');
define('_MD_TADMERGE_MERGE', 'Merge the uploaded (or selected) data file with the overprinted file');
define('_MD_TADMERGE_MERGER_XLSX_FILE', 'Data Source');
define('_MD_TADMERGE_MERGER_TPL_FILE', 'application file');
define('_MD_TADMERGE_MERGER_MERGE_TO', 'apply to %s (%s)');
define('_MD_TADMERGE_MERGER_DOWNLOAD_ALL', 'Download all (%s individual files)');
define('_MD_TADMERGE_MERGER_REMERGE', 'Re-merge');
define('_MD_TADMERGE_MERGER_RUN', 'Perform Merger');
define('_MD_TADMERGE_MERGER_VIEW', 'View');
define('_MD_TADMERGE_MERGER_README', 'Instructions');
define('_MD_TADMERGE_MERGER_DEL_TEMP', 'Delete sleeve file (does not delete corresponding data file)');
define('_MD_TADMERGE_MERGER_DEL_DATA', 'Delete the data file (without deleting the corresponding sleeve)');
define('_MD_TADMERGE_INDEX', 'consolidated overprint');
define('_MD_TADMERGE_MERGED', 'merged');
define('_MD_TADMERGE_NEED_BOTH_FILES', 'Please upload (or select) both a data file and an overprint file');
define('_MD_TADMERGE_FILE_NOT_FOUND', 'The specified file was not found');
define('_MD_TADMERGE_NEED_ZIP', 'The PHP zip extension is not enabled on this server, so merging is not possible');
define('_MD_TADMERGE_BAD_ODT', 'The overprint file is not a valid odt file');
define('_MD_TADMERGE_README_TITLE', 'Mail Merge Instructions');
define('_MD_TADMERGE_README_NEED_FILES', 'To merge, you need at least two files:');
define('_MD_TADMERGE_README_DATA_FILE', 'A data file (e.g. a student list). Only Excel .xlsx format is currently supported.');
define('_MD_TADMERGE_README_TPL_FILE', 'An overprint file (the document to print). Only .odt format is currently supported (LibreOffice or OpenOffice.org is recommended).');
define('_MD_TADMERGE_README_VARS', 'The first row of the spreadsheet becomes the variable names, e.g. %1$s and %2$s in the picture. In the overprint file, use %3$s and %4$s to insert the values.');
define('_MD_TADMERGE_README_COL1', '模組名稱');
define('_MD_TADMERGE_README_COL2', '作者');
define('_MD_TADMERGE_README_BIND', 'You can upload a data file and an overprint file at the same time; they will be linked automatically.');
define('_MD_TADMERGE_README_ONE_DATA_MANY_TPL', 'One data file can be applied to several .odt files (e.g. the same student list for different certificates or awards).');
define('_MD_TADMERGE_README_ONE_TPL_MANY_DATA', 'One overprint file can also be applied to different data files (e.g. the same report card for student lists of different school years).');
define('_MD_TADMERGE_README_IMG_ALT', 'Illustration of how the first row of the spreadsheet maps to {field name} in the overprint file');
define('_MD_TADMERGE_INDEX_LEAD', 'Upload an Excel data file and an odt overprint file; one merged document is created for each row of the data file.');
define('_MD_TADMERGE_STEP_DATA', 'Data file');
define('_MD_TADMERGE_STEP_TPL', 'Overprint file');
define('_MD_TADMERGE_LIST_TITLE', 'My merge jobs');
define('_MD_TADMERGE_LIST_COUNT', '%s data file(s)');
define('_MD_TADMERGE_NO_TPL', 'No overprint file linked yet');
