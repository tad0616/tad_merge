<?php
namespace XoopsModules\Tad_merge;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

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

/**
 * Class Update
 */
class Update
{
    //data_center 加入 sort
    public static function chk_dc_sort()
    {
        global $xoopsDB;
        $sql = 'select count(`sort`) from ' . $xoopsDB->prefix('tad_merge_data_center');
        $result = $xoopsDB->query($sql);
        if (empty($result)) {
            return true;
        }

        return false;
    }

    public static function go_dc_sort()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_merge_data_center') . " ADD `sort` mediumint(9) unsigned COMMENT '顯示順序' after `col_id`";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/tad_merge/admin/index.php', 30, $xoopsDB->error());
    }

    // files_center 的 files_sn 仍為 smallint（上限 65535）
    public static function chk_files_sn_int()
    {
        global $xoopsDB;
        $sql = 'SHOW COLUMNS FROM `' . $xoopsDB->prefix('tad_merge_files_center') . "` LIKE 'files_sn'";
        $result = $xoopsDB->queryF($sql);
        if (!$result) {
            return false;
        }
        $row = $xoopsDB->fetchArray($result);

        return !empty($row['Type']) && false !== stripos($row['Type'], 'smallint');
    }

    public static function go_files_sn_int()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_merge_files_center') . "` MODIFY `files_sn` int(10) unsigned NOT NULL AUTO_INCREMENT COMMENT '檔案流水號'";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/tad_merge/admin/index.php', 30, $xoopsDB->error());
    }

    // files_center 缺少 (col_name, col_sn) 索引
    public static function chk_files_col_index()
    {
        global $xoopsDB;
        $sql = 'SHOW INDEX FROM `' . $xoopsDB->prefix('tad_merge_files_center') . "` WHERE `Key_name` = 'col_name_sn'";
        $result = $xoopsDB->queryF($sql);
        if (!$result) {
            return false;
        }

        return !$xoopsDB->fetchArray($result);
    }

    public static function go_files_col_index()
    {
        global $xoopsDB;
        // MyISAM 索引長度上限 1000 bytes，varchar(255) 只取前 50 字
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_merge_files_center') . '` ADD INDEX `col_name_sn` (`col_name`(50), `col_sn`(50))';
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/tad_merge/admin/index.php', 30, $xoopsDB->error());
    }

    // 禁止以網址直接存取 uploads/tad_merge（上傳檔與合併結果一律經 index.php 檢查權限後下載）
    public static function protect_upload_dir()
    {
        $dir = XOOPS_ROOT_PATH . '/uploads/tad_merge';
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return false;
        }
        $content = "# 合併套印：禁止直接存取上傳檔與合併結果，請透過模組下載\n"
            . "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n"
            . "<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n";
        $file = "{$dir}/.htaccess";
        if (is_file($file) && file_get_contents($file) === $content) {
            return true;
        }

        return false !== file_put_contents($file, $content);
    }
}
