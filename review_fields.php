<?php
const DIMENSIONS = ['privacy'=>'私密性','service'=>'服务舒适度','portion'=>'分量','atmosphere'=>'氛围','value'=>'性价比'];
function rating_line($row) {
    $parts = [];
    foreach (DIMENSIONS as $field=>$label) {
        if (isset($row[$field.'_score'])) $parts[] = $label.' '.(int)$row[$field.'_score'];
    }
    return '<div class="small text-muted">'.implode(' · ', $parts).'</div>';
}
