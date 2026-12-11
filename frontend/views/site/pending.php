<?php
/** @var yii\web\View $this */

use yii\bootstrap5\Html;

$this->title = 'Registration Pending';
?>
<div class="row justify-content-center my-5">
    <div class="col-md-7 text-center">
        <div class="card border-0 glass-card p-5 shadow shadow-lg">
            <div class="card-body">
                <div class="mb-4">
                    <span class="fa-stack fa-3x text-warning">
                        <i class="fa-solid fa-circle fa-stack-2x"></i>
                        <i class="fa-solid fa-hourglass-half fa-stack-1x fa-inverse"></i>
                    </span>
                </div>
                
                <h2 class="outfit-font text-dark mb-3">Registration Received Successfully</h2>
                <h4 class="text-secondary mb-4">Pending Administrator Approval</h4>
                
                <div class="p-4 bg-light rounded-4 text-start mb-4">
                    <p class="mb-2"><strong>What happens next?</strong></p>
                    <ol class="mb-0 text-secondary">
                        <li class="mb-2">Our administration team will review your company registration details.</li>
                        <li class="mb-2">We will check the provided documents and verify your information.</li>
                        <li class="mb-0">Once approved, you will receive a confirmation email and will be able to sign in.</li>
                    </ol>
                </div>

                <p class="text-secondary small mb-4">
                    If you have any questions or need to speed up the process, please contact support at 
                    <a href="mailto:support@example.com" class="text-indigo fw-semibold">support@example.com</a>.
                </p>

                <div>
                    <a href="<?= \yii\helpers\Url::to(['/site/login']) ?>" class="btn btn-premium px-4 shadow-sm">
                        <i class="fa-solid fa-arrow-left-long me-2"></i> Back to Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
