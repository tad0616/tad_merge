<?php
use XoopsModules\Tad_merge\Update;

if (!class_exists('XoopsModules\Tad_merge\Update')) {
    require dirname(__DIR__) . '/preloads/autoloader.php';
}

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

function xoops_module_update_tad_merge($module, $old_version)
{
    global $xoopsDB;

    // data_center 加入 sort
    if (Update::chk_dc_sort()) {
        Update::go_dc_sort();
    }

    // files_center 的 files_sn 改為 int
    if (Update::chk_files_sn_int()) {
        Update::go_files_sn_int();
    }

    // files_center 加入 (col_name, col_sn) 索引
    if (Update::chk_files_col_index()) {
        Update::go_files_col_index();
    }

    // 禁止直接存取上傳目錄
    Update::protect_upload_dir();

    return true;
}
