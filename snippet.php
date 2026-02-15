<?php
/****** В данном случае снимаем с публикации все что находится в родителе независимо от уровня вложенности  *******/
$children = $modx->getIterator('modResource', ['parent' => 222]);
 
foreach ($children as $child) {
    updateRecursively($modx, $child);
}
 
function updateRecursively($modx, modResource $resource) {
    $resource->set('published', 0);
    $resource->save();
 
    $children = $modx->getIterator('modResource', [
        'parent' => $resource->get('id')
    ]);
 
    foreach ($children as $child) {
        updateRecursively($modx, $child);
    }
}
