<?php
use XoopsModules\Tad_merge\Update;
use XoopsModules\Tadtools\Utility;
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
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


function xoops_module_install_tad_merge(&$module)
{

    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_merge");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_merge/file");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_merge/image");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_merge/image/.thumbs");

    // 禁止直接存取上傳目錄
    Update::protect_upload_dir();

    return true;
}
