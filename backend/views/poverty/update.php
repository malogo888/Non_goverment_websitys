<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Poverty */

$this->title = 'Update Poverty Record: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Poverty Records', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';

?>

<div class="form-container">
    <div class="form-header">
        <h1><i class="fas fa-edit"></i> Update Poverty Record</h1>
        <p>Edit beneficiary information - <?= Html::encode($model->name) ?></p>
    </div>

    <div class="form-body">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>
</div>

