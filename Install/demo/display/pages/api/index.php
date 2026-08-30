<?
use app\pages\Page;
use app\models\UserMDL;
use app\pages\Pages;

/**
 * @var $this Page
 */
$App = $this->Application();
?>
<div class="content-wrapper">
    <div class="div-block-32" style="width: 100%; flex-wrap: nowrap;">
        <div class="tab-content active col-sm-6">
            Checking <b><?=$this->Properties()->getVar('api1_name')?> API</b>...<br/>
            <?
            if ($this->Properties()->getVar('api1_error')) {
                ?>
                API returned the next error: <br/>
                <?=$this->Properties()->getVar('api1_error')?>
                <?
            } else {
                ?>
                <img src="<?=$this->Properties()->getVar('api1_result')?>" />
                <br/><br/>
                API works fine.
                <?
            }
            ?>
        </div>
        <div class="tab-content active col-sm-6" style="word-break: break-all; text-align: left;">
            Checking <b><?=$this->Properties()->getVar('api2_name')?> API</b>...<br/>
            <?
            if ($this->Properties()->getVar('api2_error')) {
                ?>
                API returned the next error: <br/>
                <?=$this->Properties()->getVar('api2_error')?>
                <?
            } else {
                ?>
                Got first user <i><?=$this->Properties()->getVar('api2_result_username')?></i>
                with email <i><?=$this->Properties()->getVar('api2_result_email')?></i>.<br/>
                Trying to authenticate with password...
                <br/><br/>
                Authorization completed. Received tokens for <i><?=$this->Properties()->getVar('api2_result_username')?></i>: <br/>
                <?=$this->Properties()->getVar('api2_result_accessToken')?>
                <br/>
                <?=$this->Properties()->getVar('api2_result_refreshToken')?> .
                <br/><br/>
                Trying to use refresh token
                <?=mb_substr($this->Properties()->getVar('api2_result_refreshToken'), 0, 10)?>...<?=mb_substr($this->Properties()->getVar('api2_result_refreshToken'), -10)?>
                <br/><br/>
                Tokens refresh complete. New (maybe same?) tokens are: <br/>
                <?=$this->Properties()->getVar('api2_result_accessToken_new')?>
                <br/>
                <?=$this->Properties()->getVar('api2_result_refreshToken_new')?> .<br/><br/>
                API works fine.
                <?
            }
            ?>
        </div>
    </div>
</div>
