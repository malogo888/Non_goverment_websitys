<?php


use yii\helpers\Html;

$this->title = 'About Us';
?>
<style>
    .site-about {
        max-width: 880px;
        margin: 0 auto;
        padding: 32px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }
    .site-about h1 {
        font-size: 2.7rem;
        margin-bottom: 28px;
        color: #1b3a57;
        letter-spacing: -0.03em;
        text-align: center;
    }
    .section-box {
        padding: 22px 24px;
        margin-bottom: 20px;
        border-radius: 12px;
        border-left: 5px solid;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }
    .section-box h2 {
        margin-top: 0;
        margin-bottom: 14px;
        font-size: 1.4rem;
        letter-spacing: -0.01em;
    }
    .section-box p,
    .section-box ul {
        line-height: 1.75;
        font-size: 0.95rem;
        margin-bottom: 0;
    }
    .section-box ul {
        padding-left: 22px;
        margin: 0;
    }
    .section-box ul li {
        margin-bottom: 8px;
    }
    
    /* Mission Box */
    .mission-box {
        background: #e8f4f8;
        border-left-color: #2196f3;
    }
    .mission-box h2 {
        color: #0d47a1;
    }
    
    /* Vision Box */
    .vision-box {
        background: #f0e6ff;
        border-left-color: #9c27b0;
    }
    .vision-box h2 {
        color: #6a1b9a;
    }
    
    /* Core Values Box */
    .values-box {
        background: #fff3e0;
        border-left-color: #ff9800;
    }
    .values-box h2 {
        color: #e65100;
    }
    
    /* History Box */
    .history-box {
        background: #e8f5e9;
        border-left-color: #4caf50;
    }
    .history-box h2 {
        color: #1b5e20;
    }
    
    /* Contact Box */
    .contact-box {
        background: #fce4ec;
        border-left-color: #e91e63;
    }
    .contact-box h2 {
        color: #880e4f;
    }
    .contact-box p {
        margin: 0;
        line-height: 1.8;
    }
</style>
<div class="site-about">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>We are a poverty-focused NGO working to support vulnerable families in Tanzania through community programs, social support, and empowerment initiatives.</p>

    <div class="section-box mission-box">
        <h2>Mission</h2>
        <p>To reduce poverty by providing access to education, healthcare, and livelihood support for families in need.</p>
    </div>

    <div class="section-box vision-box">
        <h2>Vision</h2>
        <p>To build a stronger, self-reliant community where every family has the chance to thrive.</p>
    </div>

    <div class="section-box values-box">
        <h2>Core Values</h2>
        <ul>
            <li>Compassion</li>
            <li>Integrity</li>
            <li>Respect</li>
            <li>Community empowerment</li>
            <li>Transparency</li>
        </ul>
    </div>

    <div class="section-box history-box">
        <h2>Short History</h2>
        <p>Our NGO was founded to bring direct support to families affected by poverty in Dar es Salaam. Since then, we have worked with local partners to improve living conditions, provide assistance, and create lasting opportunities for the community.</p>
    </div>

    <div class="section-box contact-box">
        <h2>Contact Information</h2>
        <p>
            Phone: +255 712 345 678<br>
            Email: info@povertyngo.or.tz<br>
            Location: Ubungo, Dar es Salaam, Tanzania
        </p>
    </div>
</div>
