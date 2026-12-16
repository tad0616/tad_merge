<h1>合併套印使用說明</h1>
<div class="alert alert-success">
    <ol>
        <li>要合併，至少要有兩個檔：
            <ul>
                <li>資料檔（例如學生名單），目前僅支援 Excel 的 xlsx 格式。</li>
                <li>套印檔（用來列印用），目前僅支援 odt 格式（建議用 LibreOffice 或 OpenOffice.org 製作）。</li>
            </ul>
        </li>
        <li>試算表的第一列會變成變數名稱，例如圖上的：<span class="text-info">模組名稱</span>、<span class="text-info">作者</span>，在套印檔中，就可以用 <span class="text-danger">{模組名稱}</span>、<span class="text-danger">{作者}</span> 這樣的方式來套印</li>
        <li>可同時上傳資料檔及套印檔，如此會自動進行綁定。</li>
        <li>同一個資料檔，可以套用到多個的odt檔案（例如：同一份學生資料可以套用到不同的獎狀或證書上）</li>
        <li>同一個樣板檔，也可以套用到不同的資料檔上（例如：同一個成績單套印檔可以用在不同學年的學生資料上）</li>
    </ol>
</div>
<img src="images/readme.png" alt="<{$smarty.const._MD_TADMERGE_README_IMG_ALT}>" class="img-fluid img-responsive">