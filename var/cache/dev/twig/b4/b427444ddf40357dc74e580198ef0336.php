<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* components/_right.html.twig */
class __TwigTemplate_68a65eac7bb0e621f167a9684e2408de extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "components/_right.html.twig"));

        // line 1
        yield "
 <div id=\"right\">
 <!--U1USER1Z-->



<div><a href=\"http://web-of-comics.3dn.ru/forum/3-374-1\" target=\"_blank\"><img src=\"http://web-of-comics.3dn.ru/pic/banner.gif\" alt=\"Примкни к Web-of-Comics\" border=\"0\"></a></div>
<div><div id=\"vk_groups\" style=\"width: 185px; height: 178px; background: none;\"><iframe name=\"fXD2379c\" frameborder=\"0\" src=\"https://vk.com/widget_community.php?app=0&amp;width=185px&amp;_ver=1&amp;gid=10930732&amp;mode=1&amp;color1=EFEFEF&amp;color2=560000&amp;color3=900606&amp;class_name=&amp;height=200&amp;url=https%3A%2F%2Fweb-of-comics.3dn.ru%2F&amp;referrer=https%3A%2F%2Fweb-of-comics.3dn.ru%2Fforum%2F30-1494-1&amp;title=Web-of-Comics%3A%20%D0%BA%D0%BE%D0%BC%D0%B8%D0%BA%D1%81%D1%8B%20%D0%BD%D0%B0%20%D1%80%D1%83%D1%81%D1%81%D0%BA%D0%BE%D0%BC%2C%20%D0%BF%D0%B5%D1%80%D0%B5%D0%B2%D0%BE%D0%B4%D1%8B%20%D0%BA%D0%BE%D0%BC%D0%B8%D0%BA%D1%81%D0%BE%D0%B2%20Marvel%2C%20DC%20%D0%B8%20%D0%B4%D1%80.&amp;19bb134f0ed\" width=\"185\" height=\"141\" scrolling=\"no\" id=\"vkwidget1\" style=\"overflow: hidden; height: 178px;\"></iframe></div></div>
<div><a href=\"http://twitter.com/WebofComics\" target=\"_blank\"><img src=\"http://web-of-comics.3dn.ru/pic/woc_twitter.jpg\" width=\"185\" height=\"50\" alt=\"Твиттер WoC\" border=\"0\"></a></div>
<div><a href=\"http://comicsdb.ru/\" target=\"_blank\"><img src=\"http://web-of-comics.3dn.ru/pic/woc_base.jpg\" width=\"185\" height=\"50\" alt=\"База переводов комиксов\" border=\"0\"></a></div>

<br>
<iframe frameborder=\"0\" allowtransparency=\"true\" scrolling=\"no\" src=\"https://money.yandex.ru/embed/small.xml?account=410012335795289&amp;quickpay=small&amp;yamoney-payment-type=on&amp;button-text=06&amp;button-size=s&amp;button-color=white&amp;targets=%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C+%D0%BF%D1%80%D0%BE%D0%B5%D0%BA%D1%82+Web-of-Comics&amp;default-sum=15&amp;successURL=http%3A%2F%2Fweb-of-comics.3dn.ru\" width=\"145\" height=\"31\"></iframe>

<script type=\"text/javascript\" src=\"//vk.com/js/api/openapi.js?97\"></script>
<script type=\"text/javascript\">
VK.Widgets.Group(\"vk_groups\", {mode: 1, width: \"185\", height: \"200\", color1: 'EFEFEF', color2: '560000', color3: '900606'}, 10930732);
</script><!--/U1USER1Z-->
 <!--U1CLEFTER1Z--><!-- <block6> -->

<div class=\"block\">
<div class=\"block_title\" align=\"center\"><!-- <bt> --><!--<s5158>-->Форма входа<!--</s>--><!-- </bt> --></div>
<div class=\"block_content\"><!-- <bc> --><div id=\"uidLogForm\" class=\"auth-block\" align=\"center\">
\t\t\t\t<div id=\"uidLogButton\" class=\"auth-block-social\">
\t\t\t\t\t<div class=\"login-button-container\"><button class=\"loginButton\" onclick=\"window.open('https://login.uid.me/?site=4web-of-comics&amp;ref='+escape(location.protocol + '//' + ('web-of-comics.3dn.ru' || location.hostname) + location.pathname + ((location.hash ? (location.search ? location.search + '&amp;' : '?') + 'rnd=' + Date.now() + location.hash : (location.search || '' )))),'uidLoginWnd','width=580,height=450,resizable=yes,titlebar=yes')\">Войти через uID</button></div>
\t\t\t\t\t<div class=\"auth-social-list\"><a href=\"javascript:;\" onclick=\"return uSocialLogin('vkontakte');\" data-social=\"vkontakte\" class=\"login-with vkontakte\" title=\"Войти через ВКонтакте\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('yandex');\" data-social=\"yandex\" class=\"login-with yandex\" title=\"Войти через Яндекс\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('google');\" data-social=\"google\" class=\"login-with google\" title=\"Войти через Google\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('ok');\" data-social=\"ok\" class=\"login-with ok\" title=\"Войти через Одноклассники\" rel=\"nofollow\"><i></i></a></div>
\t\t\t\t\t<div class=\"auth-block-switcher\">
\t\t\t\t\t\t<a href=\"javascript:;\" class=\"noun\" onclick=\"document.getElementById('uidLogButton').style.display='none';document.getElementById('baseLogForm').style.display='';\" title=\"Используйте, если окно авторизации через uID не открывается\">Старая форма входа</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<div id=\"baseLogForm\" class=\"auth-block-base\" style=\"display:none\">
\t\t<script>
\t\tsendFrm549139 = function( form, data = {} ) {
\t\t\tvar o   = \$('#frmLg549139')[0];
\t\t\tvar pos = _uGetOffset(o);
\t\t\tvar o2  = \$('#blk549139')[0];
\t\t\tdocument.body.insertBefore(o2, document.body.firstChild);
\t\t\t\$(o2).css({top:(pos['top'])+'px',left:(pos['left'])+'px',width:o.offsetWidth+'px',height:o.offsetHeight+'px',display:''}).html('<div align=\"left\" style=\"padding:5px;\"><div class=\"myWinLoad\"></div></div>');
\t\t\t_uPostForm(form, { type:'POST', url:'/index/sub/', data, error:function() {
\t\t\t\t\$('#blk549139').html('<div align=\"left\" style=\"padding:10px;\"><div class=\"myWinLoadSF\" title=\"Невозможно выполнить запрос, попробуйте позже\"></div></div>');
\t\t\t\t_uWnd.alert('<div class=\"myWinError\">Невозможно выполнить запрос, попробуйте позже</div>', '', {w:250, h:90, tm:3000, pad:'15px'} );
\t\t\t\tsetTimeout(\"\$('#blk549139').css('display', 'none');\", '1500');
\t\t\t}});
\t\t\treturn false
\t\t}
\t\t
\t\t</script>

\t\t<div id=\"blk549139\" style=\"border:1px solid #CCCCCC;position:absolute;z-index:82;background:url('/.s/img/fr/g.gif');display:none;\"></div>

\t\t<form id=\"frmLg549139\" class=\"login-form local-auth\" action=\"/index/sub/\" method=\"post\" onsubmit=\"return sendFrm549139(this)\" data-submitter=\"sendFrm549139\">
\t\t\t
<table border=\"0\" cellspacing=\"1\" cellpadding=\"0\" width=\"100%\">

<tbody><tr><td width=\"20%\" nowrap=\"nowrap\">E-mail:</td><td><input class=\"loginField\" type=\"text\" name=\"user\" value=\"\" size=\"20\" style=\"width:100%;\" maxlength=\"50\"></td></tr>
<tr><td>Пароль:</td><td><input class=\"loginField\" type=\"password\" name=\"password\" size=\"20\" style=\"width:100%\" maxlength=\"15\"></td></tr>
</tbody></table>
<table border=\"0\" cellspacing=\"1\" cellpadding=\"0\" width=\"100%\">
<tbody><tr><td nowrap=\"\"><input id=\"remsitePage1\" type=\"checkbox\" name=\"rem\" value=\"1\" checked=\"checked\"><label for=\"remsitePage1\">запомнить</label> </td><td align=\"right\" valign=\"top\"><input class=\"loginButton\" name=\"sbm\" type=\"submit\" value=\"Вход\"></td></tr>
<tr><td colspan=\"2\"><div style=\"font-size:7pt;text-align:center;\"><a href=\"javascript:;\" rel=\"nofollow\" onclick=\"new _uWnd('Prm','Напоминание пароля',300,130,{ closeonesc:1 },{url:'/index/5'});return false;\">Забыл пароль</a> | <a href=\"/register\">Регистрация</a></div></td></tr>
</tbody></table>

\t\t\t<input type=\"hidden\" name=\"a\" value=\"2\">
\t\t\t<input type=\"hidden\" name=\"ajax\" value=\"1\">
\t\t\t<input type=\"hidden\" name=\"rnd\" value=\"139\">
\t\t\t
\t\t\t<div class=\"social-label\">или</div><div class=\"auth-social-list\"><a href=\"javascript:;\" onclick=\"return uSocialLogin('vkontakte');\" data-social=\"vkontakte\" class=\"login-with vkontakte\" title=\"Войти через ВКонтакте\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('yandex');\" data-social=\"yandex\" class=\"login-with yandex\" title=\"Войти через Яндекс\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('google');\" data-social=\"google\" class=\"login-with google\" title=\"Войти через Google\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('ok');\" data-social=\"ok\" class=\"login-with ok\" title=\"Войти через Одноклассники\" rel=\"nofollow\"><i></i></a></div>
\t\t</form></div></div><!-- </bc> --></div>
</div>

<!-- </block6> --><!--/U1CLEFTER1Z-->
 </div>";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "components/_right.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("
 <div id=\"right\">
 <!--U1USER1Z-->



<div><a href=\"http://web-of-comics.3dn.ru/forum/3-374-1\" target=\"_blank\"><img src=\"http://web-of-comics.3dn.ru/pic/banner.gif\" alt=\"Примкни к Web-of-Comics\" border=\"0\"></a></div>
<div><div id=\"vk_groups\" style=\"width: 185px; height: 178px; background: none;\"><iframe name=\"fXD2379c\" frameborder=\"0\" src=\"https://vk.com/widget_community.php?app=0&amp;width=185px&amp;_ver=1&amp;gid=10930732&amp;mode=1&amp;color1=EFEFEF&amp;color2=560000&amp;color3=900606&amp;class_name=&amp;height=200&amp;url=https%3A%2F%2Fweb-of-comics.3dn.ru%2F&amp;referrer=https%3A%2F%2Fweb-of-comics.3dn.ru%2Fforum%2F30-1494-1&amp;title=Web-of-Comics%3A%20%D0%BA%D0%BE%D0%BC%D0%B8%D0%BA%D1%81%D1%8B%20%D0%BD%D0%B0%20%D1%80%D1%83%D1%81%D1%81%D0%BA%D0%BE%D0%BC%2C%20%D0%BF%D0%B5%D1%80%D0%B5%D0%B2%D0%BE%D0%B4%D1%8B%20%D0%BA%D0%BE%D0%BC%D0%B8%D0%BA%D1%81%D0%BE%D0%B2%20Marvel%2C%20DC%20%D0%B8%20%D0%B4%D1%80.&amp;19bb134f0ed\" width=\"185\" height=\"141\" scrolling=\"no\" id=\"vkwidget1\" style=\"overflow: hidden; height: 178px;\"></iframe></div></div>
<div><a href=\"http://twitter.com/WebofComics\" target=\"_blank\"><img src=\"http://web-of-comics.3dn.ru/pic/woc_twitter.jpg\" width=\"185\" height=\"50\" alt=\"Твиттер WoC\" border=\"0\"></a></div>
<div><a href=\"http://comicsdb.ru/\" target=\"_blank\"><img src=\"http://web-of-comics.3dn.ru/pic/woc_base.jpg\" width=\"185\" height=\"50\" alt=\"База переводов комиксов\" border=\"0\"></a></div>

<br>
<iframe frameborder=\"0\" allowtransparency=\"true\" scrolling=\"no\" src=\"https://money.yandex.ru/embed/small.xml?account=410012335795289&amp;quickpay=small&amp;yamoney-payment-type=on&amp;button-text=06&amp;button-size=s&amp;button-color=white&amp;targets=%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C+%D0%BF%D1%80%D0%BE%D0%B5%D0%BA%D1%82+Web-of-Comics&amp;default-sum=15&amp;successURL=http%3A%2F%2Fweb-of-comics.3dn.ru\" width=\"145\" height=\"31\"></iframe>

<script type=\"text/javascript\" src=\"//vk.com/js/api/openapi.js?97\"></script>
<script type=\"text/javascript\">
VK.Widgets.Group(\"vk_groups\", {mode: 1, width: \"185\", height: \"200\", color1: 'EFEFEF', color2: '560000', color3: '900606'}, 10930732);
</script><!--/U1USER1Z-->
 <!--U1CLEFTER1Z--><!-- <block6> -->

<div class=\"block\">
<div class=\"block_title\" align=\"center\"><!-- <bt> --><!--<s5158>-->Форма входа<!--</s>--><!-- </bt> --></div>
<div class=\"block_content\"><!-- <bc> --><div id=\"uidLogForm\" class=\"auth-block\" align=\"center\">
\t\t\t\t<div id=\"uidLogButton\" class=\"auth-block-social\">
\t\t\t\t\t<div class=\"login-button-container\"><button class=\"loginButton\" onclick=\"window.open('https://login.uid.me/?site=4web-of-comics&amp;ref='+escape(location.protocol + '//' + ('web-of-comics.3dn.ru' || location.hostname) + location.pathname + ((location.hash ? (location.search ? location.search + '&amp;' : '?') + 'rnd=' + Date.now() + location.hash : (location.search || '' )))),'uidLoginWnd','width=580,height=450,resizable=yes,titlebar=yes')\">Войти через uID</button></div>
\t\t\t\t\t<div class=\"auth-social-list\"><a href=\"javascript:;\" onclick=\"return uSocialLogin('vkontakte');\" data-social=\"vkontakte\" class=\"login-with vkontakte\" title=\"Войти через ВКонтакте\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('yandex');\" data-social=\"yandex\" class=\"login-with yandex\" title=\"Войти через Яндекс\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('google');\" data-social=\"google\" class=\"login-with google\" title=\"Войти через Google\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('ok');\" data-social=\"ok\" class=\"login-with ok\" title=\"Войти через Одноклассники\" rel=\"nofollow\"><i></i></a></div>
\t\t\t\t\t<div class=\"auth-block-switcher\">
\t\t\t\t\t\t<a href=\"javascript:;\" class=\"noun\" onclick=\"document.getElementById('uidLogButton').style.display='none';document.getElementById('baseLogForm').style.display='';\" title=\"Используйте, если окно авторизации через uID не открывается\">Старая форма входа</a>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<div id=\"baseLogForm\" class=\"auth-block-base\" style=\"display:none\">
\t\t<script>
\t\tsendFrm549139 = function( form, data = {} ) {
\t\t\tvar o   = \$('#frmLg549139')[0];
\t\t\tvar pos = _uGetOffset(o);
\t\t\tvar o2  = \$('#blk549139')[0];
\t\t\tdocument.body.insertBefore(o2, document.body.firstChild);
\t\t\t\$(o2).css({top:(pos['top'])+'px',left:(pos['left'])+'px',width:o.offsetWidth+'px',height:o.offsetHeight+'px',display:''}).html('<div align=\"left\" style=\"padding:5px;\"><div class=\"myWinLoad\"></div></div>');
\t\t\t_uPostForm(form, { type:'POST', url:'/index/sub/', data, error:function() {
\t\t\t\t\$('#blk549139').html('<div align=\"left\" style=\"padding:10px;\"><div class=\"myWinLoadSF\" title=\"Невозможно выполнить запрос, попробуйте позже\"></div></div>');
\t\t\t\t_uWnd.alert('<div class=\"myWinError\">Невозможно выполнить запрос, попробуйте позже</div>', '', {w:250, h:90, tm:3000, pad:'15px'} );
\t\t\t\tsetTimeout(\"\$('#blk549139').css('display', 'none');\", '1500');
\t\t\t}});
\t\t\treturn false
\t\t}
\t\t
\t\t</script>

\t\t<div id=\"blk549139\" style=\"border:1px solid #CCCCCC;position:absolute;z-index:82;background:url('/.s/img/fr/g.gif');display:none;\"></div>

\t\t<form id=\"frmLg549139\" class=\"login-form local-auth\" action=\"/index/sub/\" method=\"post\" onsubmit=\"return sendFrm549139(this)\" data-submitter=\"sendFrm549139\">
\t\t\t
<table border=\"0\" cellspacing=\"1\" cellpadding=\"0\" width=\"100%\">

<tbody><tr><td width=\"20%\" nowrap=\"nowrap\">E-mail:</td><td><input class=\"loginField\" type=\"text\" name=\"user\" value=\"\" size=\"20\" style=\"width:100%;\" maxlength=\"50\"></td></tr>
<tr><td>Пароль:</td><td><input class=\"loginField\" type=\"password\" name=\"password\" size=\"20\" style=\"width:100%\" maxlength=\"15\"></td></tr>
</tbody></table>
<table border=\"0\" cellspacing=\"1\" cellpadding=\"0\" width=\"100%\">
<tbody><tr><td nowrap=\"\"><input id=\"remsitePage1\" type=\"checkbox\" name=\"rem\" value=\"1\" checked=\"checked\"><label for=\"remsitePage1\">запомнить</label> </td><td align=\"right\" valign=\"top\"><input class=\"loginButton\" name=\"sbm\" type=\"submit\" value=\"Вход\"></td></tr>
<tr><td colspan=\"2\"><div style=\"font-size:7pt;text-align:center;\"><a href=\"javascript:;\" rel=\"nofollow\" onclick=\"new _uWnd('Prm','Напоминание пароля',300,130,{ closeonesc:1 },{url:'/index/5'});return false;\">Забыл пароль</a> | <a href=\"/register\">Регистрация</a></div></td></tr>
</tbody></table>

\t\t\t<input type=\"hidden\" name=\"a\" value=\"2\">
\t\t\t<input type=\"hidden\" name=\"ajax\" value=\"1\">
\t\t\t<input type=\"hidden\" name=\"rnd\" value=\"139\">
\t\t\t
\t\t\t<div class=\"social-label\">или</div><div class=\"auth-social-list\"><a href=\"javascript:;\" onclick=\"return uSocialLogin('vkontakte');\" data-social=\"vkontakte\" class=\"login-with vkontakte\" title=\"Войти через ВКонтакте\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('yandex');\" data-social=\"yandex\" class=\"login-with yandex\" title=\"Войти через Яндекс\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('google');\" data-social=\"google\" class=\"login-with google\" title=\"Войти через Google\" rel=\"nofollow\"><i></i></a><a href=\"javascript:;\" onclick=\"return uSocialLogin('ok');\" data-social=\"ok\" class=\"login-with ok\" title=\"Войти через Одноклассники\" rel=\"nofollow\"><i></i></a></div>
\t\t</form></div></div><!-- </bc> --></div>
</div>

<!-- </block6> --><!--/U1CLEFTER1Z-->
 </div>", "components/_right.html.twig", "/var/www/html/templates/components/_right.html.twig");
    }
}
