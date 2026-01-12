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

/* woc/index.html.twig */
class __TwigTemplate_dc0c7842b64932391f3ee33a41202891 extends Template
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

        $this->blocks = [
            'stylesheets' => [$this, 'block_stylesheets'],
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 5
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "woc/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 5);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 1
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 2
        yield "<link rel=\"stylesheet\" href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/styles.css"), "html", null, true);
        yield "\">
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 7
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Приветствие";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 10
        yield "    <!-- <h1>";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["message"]) || array_key_exists("message", $context) ? $context["message"] : (function () { throw new RuntimeError('Variable "message" does not exist.', 10, $this->source); })()), "html", null, true);
        yield "</h1> -->


    <div id=\"view\"><!--/U1AHEADER1Z-->
 <!-- <middle> -->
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
 </div>
 <div id=\"content\"><!-- <body> --><div class=\"page-content-wrapper\"><div id=\"nativeroll_video_cont\" style=\"display:none;\"></div><div class=\"js-teasers-wrapper\"></div><script>
\t\t\t\tfunction spages(p, link) {
\t\t\t\t\tif (1) return !!location.assign(link.href);
\t\t\t\t\tajaxPageController.showLoader();
\t\t\t\t\t_uPostForm('', {url:'news/' + p + '-0-0-0-0-0-' + Date.now() } );
\t\t\t\t}</script>
\t\t\t\t<div id=\"allEntries\"><div id=\"entryID2684\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_x_men_001_006/2024-05-16-2684\">Ultimate X-Men 001-006</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><a href=\"https://vk.com/webofcomics?w=wall-10930732_29105\"><img alt=\"\" class=\"\" src=\"https://sun9-29.userapi.com/impg/VZzUJKDrU6SayDXXGRPnOJLjk2KGtqe4Ld8LaA/ReVSkvR4qDQ.jpg?size=807x514&amp;quality=95&amp;sign=458c6825a0126336f003bf5744c712da&amp;c_uniq_tag=_afavL9UD0WWSY_hregQsvs4Uh6s3E2FuYWViLeTGbQ&amp;type=album\" style=\"width: 550px; height: 350px;\"></a></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-1', 'up1', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">korotkov</a> |
Дата: <span title=\"18:37\">16.05.2024</span> |
Просмотров: 3643
| <a href=\"/news/ultimate_x_men_001_006/2024-05-16-2684#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2683\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_marvel_team_up_1/2024-03-21-2683\">Ultimate Marvel Team-Up 1</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun9-9.userapi.com/impg/ePYhCUFjMF1Vf7yVBJys70w5pSSezWNjsDdAPA/UV3Pdqo50nk.jpg?size=1405x2160&amp;quality=96&amp;sign=994d7a7a6d82ccdda0a8e9f2e8f415ea&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Ultimate Marvel Team-Up #1<br>
Перевод: Metallord<br>
Оформление: grey-hero, Metallord</b><br>
<br>
Ультиматовый молодой паук и вечно небритый Рося.<br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/42-1997-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"11:15\">21.03.2024</span> |
Просмотров: 1237
| <a href=\"/news/ultimate_marvel_team_up_1/2024-03-21-2683#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2682\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/superior_spider_man_3_4/2024-03-21-2682\">Superior Spider-Man 3, 4</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><b></b><div style=\"text-align: center;\"><b>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1987-1\">
 <img height=\"220\" src=\"https://sun9-53.userapi.com/impg/tZF07kHIQjHYdYdqtAXHx0ciDXa8LUTYIJrcnA/aDu39EMk1-o.jpg?size=1405x2160&amp;quality=96&amp;sign=a33ac583cd4ee28ac83e9a99b88f543c&amp;type=album\">
 </a>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1987-1\">
 <img height=\"220\" src=\"https://sun4-20.userapi.com/impg/gNabZi79LhBx9F9p83izkCqOMXIJe-c3ba-RiQ/RpDOo6wjwoY.jpg?size=1405x2160&amp;quality=96&amp;sign=b7b7b6ba4d1e23a54a05c76054814feb&amp;type=album\">
 </a>
</b> <br></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"11:08\">21.03.2024</span> |
Просмотров: 793
| <a href=\"/news/superior_spider_man_3_4/2024-03-21-2682#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2681\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/alpha_flight_2_3/2024-03-21-2681\">Alpha Flight 2, 3</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><b></b><div style=\"text-align: center;\"><b>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1996-1\">
 <img height=\"220\" src=\"https://sun4-20.userapi.com/impg/VDKZ3ZeCqV0aAdpBwyO4JNaN2oc84EtoXum0cw/ps4v7NCVnsI.jpg?size=1405x2160&amp;quality=96&amp;sign=a9624549f65ff3531e5faeab0690fd95&amp;type=album\">
 </a>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1996-1\">
 <img height=\"220\" src=\"https://sun4-18.userapi.com/impg/TXQvSbs6t0Ip3KCfVxYS-RR1isVGnqLkIcVOQA/uVSvCBvHxp4.jpg?size=1405x2160&amp;quality=96&amp;sign=98e888bcb06ec550f43b2f5b4959ea59&amp;type=album\">
 </a>
</b> <br></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"11:04\">21.03.2024</span> |
Просмотров: 1009
| <a href=\"/news/alpha_flight_2_3/2024-03-21-2681#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2680\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_x_men_1/2024-03-21-2680\">Ultimate X-men 1</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun9-77.userapi.com/impg/IyLE-DHiJ4TBTqFpCGnhtrsF--KlD5T3l265dA/o3Uph9rlJOk.jpg?size=1405x2160&amp;quality=96&amp;sign=963194c98415f3dbdcd3bcd864680a1d&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Ultimate X-men #1<br>
Перевод: ТорОдинсон<br>
Оформление: ma.r.tian, grey-hero, Metallord</b><br>
<br>
Творец-мечтатель Пич Момоко переизобретает вид мутантов для новой алтимейт-эпохи! В Японии юная школьница Хисако Ичики открывает в себе способность создавать вокруг себя броню и узнаёт, что она - мутант, и она не одна такая! Встречайте новое поколение мутантов, наполненное знакомыми и оригинальными персонажами из Людей Икс. Вместе им предстоит изучить свои проявляющиеся способности, открыть удивительные пути единения с фольклором, легендами и магией и выяснить, что значит быть мутантом в Алтимейт-вселенной!<br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/42-1995-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:52\">21.03.2024</span> |
Просмотров: 777
| <a href=\"/news/ultimate_x_men_1/2024-03-21-2680#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2679\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/supergirl_vol_5_55/2024-03-21-2679\">Supergirl vol.5 55</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br>
<img src=\"https://sun9-6.userapi.com/impg/9yiErn6wIl2qoySPN5FLTAmag1M8Vkj1GkZ1fw/4Yl4jVbcuO4.jpg?size=702x1080&amp;quality=96&amp;sign=9d180dca84d11e9bb10b1af28e4fbdd6&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Supergirl vol.5 #55<br>
Перевод: TenTonBrick<br>
Оформление: grey-hero<br>
</b><br>
<br>
<i>В этом коме аж целых две Супергерл! Но откуда взялась бизаррнутая?
</i><br>
<br>
<a href=\"http://web-of-comics.3dn.ru/forum/43-148-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:14\">21.03.2024</span> |
Просмотров: 801
| <a href=\"/news/supergirl_vol_5_55/2024-03-21-2679#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2678\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/supergirl_vol_7_18/2024-03-21-2678\">Supergirl vol.7 18</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br>
<img src=\"https://sun9-34.userapi.com/impg/CTGBZ9pbOKEUU50sDRt1kxmJA96FffP2kc_tHA/JSirIfYAFjk.jpg?size=702x1080&amp;quality=96&amp;sign=6516b16972f19ca65a5dcc837236f601&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Supergirl #18<br>
Перевод: алукарД<br>
Оформление: grey-hero<br>
</b><br>
<br>
<i>\"Никакого праздника! Меня сначала закрыли! Потом шарик не дали... Ничего НЕЛЬЗЯ!\"</i><br>
<br>
<a href=\"http://web-of-comics.3dn.ru/forum/43-1837-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:13\">21.03.2024</span> |
Просмотров: 1030
| <a href=\"/news/supergirl_vol_7_18/2024-03-21-2678#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2677\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/usagi_yojimbo_vol_5_1/2024-03-21-2677\">Usagi Yojimbo vol.5 1</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun4-22.userapi.com/impg/cevscgn_hZj7QzJ_QCZMBflYQ03UU3_ZcBuLEA/yZ4-6AxfDL4.jpg?size=702x1080&amp;quality=96&amp;sign=6e5516fc530c8ad9c356194235a0030f&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Usagi Yojimbo vol.5 #1<br>
Перевод: UGN<br>
Оформление: grey-hero</b><br>
<br>
После событий \"Зелёного Дракона\" наш ушастый дуэт продолжает свой путь через снежные вершины Северной Японии.<br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/44-1994-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:07\">21.03.2024</span> |
Просмотров: 1232
| <a href=\"/news/usagi_yojimbo_vol_5_1/2024-03-21-2677#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2676\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_spider_man_2/2024-03-21-2676\">Ultimate Spider-Man 2</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun9-65.userapi.com/impg/hi4CayI5p-Ee7rAyRnPhBraZt-FLwZ6zYKvHaA/qAXsfFfLYCU.jpg?size=702x1080&amp;quality=96&amp;sign=6058efc6f89f8e9be327fb04225facf0&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Ultimate Spider-Man #2<br>
Перевод: ТорОдинсон<br>
Оформление: grey-hero, Metallord</b><br>
<br>
Человек-Паук сталкивается со своим первым суперзлодеем, первый раз бессовестно палит тайну личности, Джона и Бен продолжают красть ваши сердечки, а в комиксах вовсю фигурирует Меченый... самые внимательные уже нашли его?<br>
<br>
<a href=\"http://web-of-comics.3dn.ru/forum/42-1989-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:01\">21.03.2024</span> |
Просмотров: 1262
| <a href=\"/news/ultimate_spider_man_2/2024-03-21-2676#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2675\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/daredevil_vol8_6/2024-03-21-2675\">Daredevil vol8 6</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br>
<img src=\"https://sun9-43.userapi.com/impg/7CfOJyBqP_antnPd7FOXLzeFa8yu4SkURKcNew/EX46xuEq07Y.jpg?size=702x1080&amp;quality=96&amp;sign=9a85606ddf87f29b895adfca410caafc&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Daredevil vol8 #6<br>
Перевод: Стимфалид<br>
Оформление: grey-hero<br>
</b><br>
<br>
<i>Доктор Стрендж пришел помочь Мэтту разобраться с назойливыми демонами, преследующими его из ада. Но большую часть работы Мэтту придется проделать самому...</i><br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/41-1983-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"09:59\">21.03.2024</span> |
Просмотров: 786
| <a href=\"/news/daredevil_vol8_6/2024-03-21-2675#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div class=\"catPages1\" align=\"center\" style=\"clear:both;\" id=\"pagesBlock1\"><b class=\"swchItemA\"><span>1</span></b> <a class=\"swchItem\" href=\"/news/?page2\" onclick=\"spages('2', this);return false;\"><span>2</span></a> <a class=\"swchItem\" href=\"/news/?page3\" onclick=\"spages('3', this);return false;\"><span>3</span></a> <span class=\"swchItemDots\"><span>...</span></span> <a class=\"swchItem\" href=\"/news/?page213\" onclick=\"spages('213', this);return false;\"><span>213</span></a> <a class=\"swchItem\" href=\"/news/?page214\" onclick=\"spages('214', this);return false;\"><span>214</span></a>  <a class=\"swchItem swchItem-next\" href=\"/news/?page2\" onclick=\"spages('2', this);return false;\"><span>»</span></a></div></div>
\t\t<script>
\t\t\tvar container = document.getElementById('nativeroll_video_cont');

\t\t\tif (container) {
\t\t\t\tvar parent = container.parentElement;

\t\t\t\tif (parent) {
\t\t\t\t\tconst wrapper = document.createElement('div');
\t\t\t\t\twrapper.classList.add('js-teasers-wrapper');

\t\t\t\t\tparent.insertBefore(wrapper, container.nextSibling);
\t\t\t\t}
\t\t\t}
\t\t</script>
\t</div><!-- </body> --></div>
 <div class=\"clear\"></div>
 <!-- </middle> -->
 
 <!--U1BFOOTER1Z--></div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "woc/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  107 => 10,  97 => 9,  80 => 7,  69 => 2,  59 => 1,  42 => 5,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% block stylesheets %}
<link rel=\"stylesheet\" href=\"{{ asset('css/styles.css') }}\">
{% endblock %}

{% extends 'base.html.twig' %}

{% block title %}Приветствие{% endblock %}

{% block body %}
    <!-- <h1>{{ message }}</h1> -->


    <div id=\"view\"><!--/U1AHEADER1Z-->
 <!-- <middle> -->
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
 </div>
 <div id=\"content\"><!-- <body> --><div class=\"page-content-wrapper\"><div id=\"nativeroll_video_cont\" style=\"display:none;\"></div><div class=\"js-teasers-wrapper\"></div><script>
\t\t\t\tfunction spages(p, link) {
\t\t\t\t\tif (1) return !!location.assign(link.href);
\t\t\t\t\tajaxPageController.showLoader();
\t\t\t\t\t_uPostForm('', {url:'news/' + p + '-0-0-0-0-0-' + Date.now() } );
\t\t\t\t}</script>
\t\t\t\t<div id=\"allEntries\"><div id=\"entryID2684\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_x_men_001_006/2024-05-16-2684\">Ultimate X-Men 001-006</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><a href=\"https://vk.com/webofcomics?w=wall-10930732_29105\"><img alt=\"\" class=\"\" src=\"https://sun9-29.userapi.com/impg/VZzUJKDrU6SayDXXGRPnOJLjk2KGtqe4Ld8LaA/ReVSkvR4qDQ.jpg?size=807x514&amp;quality=95&amp;sign=458c6825a0126336f003bf5744c712da&amp;c_uniq_tag=_afavL9UD0WWSY_hregQsvs4Uh6s3E2FuYWViLeTGbQ&amp;type=album\" style=\"width: 550px; height: 350px;\"></a></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-1', 'up1', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">korotkov</a> |
Дата: <span title=\"18:37\">16.05.2024</span> |
Просмотров: 3643
| <a href=\"/news/ultimate_x_men_001_006/2024-05-16-2684#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2683\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_marvel_team_up_1/2024-03-21-2683\">Ultimate Marvel Team-Up 1</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun9-9.userapi.com/impg/ePYhCUFjMF1Vf7yVBJys70w5pSSezWNjsDdAPA/UV3Pdqo50nk.jpg?size=1405x2160&amp;quality=96&amp;sign=994d7a7a6d82ccdda0a8e9f2e8f415ea&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Ultimate Marvel Team-Up #1<br>
Перевод: Metallord<br>
Оформление: grey-hero, Metallord</b><br>
<br>
Ультиматовый молодой паук и вечно небритый Рося.<br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/42-1997-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"11:15\">21.03.2024</span> |
Просмотров: 1237
| <a href=\"/news/ultimate_marvel_team_up_1/2024-03-21-2683#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2682\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/superior_spider_man_3_4/2024-03-21-2682\">Superior Spider-Man 3, 4</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><b></b><div style=\"text-align: center;\"><b>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1987-1\">
 <img height=\"220\" src=\"https://sun9-53.userapi.com/impg/tZF07kHIQjHYdYdqtAXHx0ciDXa8LUTYIJrcnA/aDu39EMk1-o.jpg?size=1405x2160&amp;quality=96&amp;sign=a33ac583cd4ee28ac83e9a99b88f543c&amp;type=album\">
 </a>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1987-1\">
 <img height=\"220\" src=\"https://sun4-20.userapi.com/impg/gNabZi79LhBx9F9p83izkCqOMXIJe-c3ba-RiQ/RpDOo6wjwoY.jpg?size=1405x2160&amp;quality=96&amp;sign=b7b7b6ba4d1e23a54a05c76054814feb&amp;type=album\">
 </a>
</b> <br></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"11:08\">21.03.2024</span> |
Просмотров: 793
| <a href=\"/news/superior_spider_man_3_4/2024-03-21-2682#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2681\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/alpha_flight_2_3/2024-03-21-2681\">Alpha Flight 2, 3</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><b></b><div style=\"text-align: center;\"><b>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1996-1\">
 <img height=\"220\" src=\"https://sun4-20.userapi.com/impg/VDKZ3ZeCqV0aAdpBwyO4JNaN2oc84EtoXum0cw/ps4v7NCVnsI.jpg?size=1405x2160&amp;quality=96&amp;sign=a9624549f65ff3531e5faeab0690fd95&amp;type=album\">
 </a>
 <a href=\"https://web-of-comics.3dn.ru/forum/41-1996-1\">
 <img height=\"220\" src=\"https://sun4-18.userapi.com/impg/TXQvSbs6t0Ip3KCfVxYS-RR1isVGnqLkIcVOQA/uVSvCBvHxp4.jpg?size=1405x2160&amp;quality=96&amp;sign=98e888bcb06ec550f43b2f5b4959ea59&amp;type=album\">
 </a>
</b> <br></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"11:04\">21.03.2024</span> |
Просмотров: 1009
| <a href=\"/news/alpha_flight_2_3/2024-03-21-2681#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2680\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_x_men_1/2024-03-21-2680\">Ultimate X-men 1</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun9-77.userapi.com/impg/IyLE-DHiJ4TBTqFpCGnhtrsF--KlD5T3l265dA/o3Uph9rlJOk.jpg?size=1405x2160&amp;quality=96&amp;sign=963194c98415f3dbdcd3bcd864680a1d&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Ultimate X-men #1<br>
Перевод: ТорОдинсон<br>
Оформление: ma.r.tian, grey-hero, Metallord</b><br>
<br>
Творец-мечтатель Пич Момоко переизобретает вид мутантов для новой алтимейт-эпохи! В Японии юная школьница Хисако Ичики открывает в себе способность создавать вокруг себя броню и узнаёт, что она - мутант, и она не одна такая! Встречайте новое поколение мутантов, наполненное знакомыми и оригинальными персонажами из Людей Икс. Вместе им предстоит изучить свои проявляющиеся способности, открыть удивительные пути единения с фольклором, легендами и магией и выяснить, что значит быть мутантом в Алтимейт-вселенной!<br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/42-1995-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:52\">21.03.2024</span> |
Просмотров: 777
| <a href=\"/news/ultimate_x_men_1/2024-03-21-2680#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2679\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/supergirl_vol_5_55/2024-03-21-2679\">Supergirl vol.5 55</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br>
<img src=\"https://sun9-6.userapi.com/impg/9yiErn6wIl2qoySPN5FLTAmag1M8Vkj1GkZ1fw/4Yl4jVbcuO4.jpg?size=702x1080&amp;quality=96&amp;sign=9d180dca84d11e9bb10b1af28e4fbdd6&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Supergirl vol.5 #55<br>
Перевод: TenTonBrick<br>
Оформление: grey-hero<br>
</b><br>
<br>
<i>В этом коме аж целых две Супергерл! Но откуда взялась бизаррнутая?
</i><br>
<br>
<a href=\"http://web-of-comics.3dn.ru/forum/43-148-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:14\">21.03.2024</span> |
Просмотров: 801
| <a href=\"/news/supergirl_vol_5_55/2024-03-21-2679#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2678\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/supergirl_vol_7_18/2024-03-21-2678\">Supergirl vol.7 18</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br>
<img src=\"https://sun9-34.userapi.com/impg/CTGBZ9pbOKEUU50sDRt1kxmJA96FffP2kc_tHA/JSirIfYAFjk.jpg?size=702x1080&amp;quality=96&amp;sign=6516b16972f19ca65a5dcc837236f601&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Supergirl #18<br>
Перевод: алукарД<br>
Оформление: grey-hero<br>
</b><br>
<br>
<i>\"Никакого праздника! Меня сначала закрыли! Потом шарик не дали... Ничего НЕЛЬЗЯ!\"</i><br>
<br>
<a href=\"http://web-of-comics.3dn.ru/forum/43-1837-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:13\">21.03.2024</span> |
Просмотров: 1030
| <a href=\"/news/supergirl_vol_7_18/2024-03-21-2678#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2677\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/usagi_yojimbo_vol_5_1/2024-03-21-2677\">Usagi Yojimbo vol.5 1</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun4-22.userapi.com/impg/cevscgn_hZj7QzJ_QCZMBflYQ03UU3_ZcBuLEA/yZ4-6AxfDL4.jpg?size=702x1080&amp;quality=96&amp;sign=6e5516fc530c8ad9c356194235a0030f&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Usagi Yojimbo vol.5 #1<br>
Перевод: UGN<br>
Оформление: grey-hero</b><br>
<br>
После событий \"Зелёного Дракона\" наш ушастый дуэт продолжает свой путь через снежные вершины Северной Японии.<br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/44-1994-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:07\">21.03.2024</span> |
Просмотров: 1232
| <a href=\"/news/usagi_yojimbo_vol_5_1/2024-03-21-2677#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2676\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/ultimate_spider_man_2/2024-03-21-2676\">Ultimate Spider-Man 2</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br><img src=\"https://sun9-65.userapi.com/impg/hi4CayI5p-Ee7rAyRnPhBraZt-FLwZ6zYKvHaA/qAXsfFfLYCU.jpg?size=702x1080&amp;quality=96&amp;sign=6058efc6f89f8e9be327fb04225facf0&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Ultimate Spider-Man #2<br>
Перевод: ТорОдинсон<br>
Оформление: grey-hero, Metallord</b><br>
<br>
Человек-Паук сталкивается со своим первым суперзлодеем, первый раз бессовестно палит тайну личности, Джона и Бен продолжают красть ваши сердечки, а в комиксах вовсю фигурирует Меченый... самые внимательные уже нашли его?<br>
<br>
<a href=\"http://web-of-comics.3dn.ru/forum/42-1989-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"10:01\">21.03.2024</span> |
Просмотров: 1262
| <a href=\"/news/ultimate_spider_man_2/2024-03-21-2676#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div id=\"entryID2675\"><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" class=\"eBlock\"><tbody><tr><td style=\"padding:3px;\">

<div class=\"eTitle\" style=\"text-align:left;\"><a href=\"/news/daredevil_vol8_6/2024-03-21-2675\">Daredevil vol8 6</a></div>
<div class=\"eMessage\" style=\"text-align:justify;clear:both;padding-top:2px;padding-bottom:2px;\"><hr><br>
<img src=\"https://sun9-43.userapi.com/impg/7CfOJyBqP_antnPd7FOXLzeFa8yu4SkURKcNew/EX46xuEq07Y.jpg?size=702x1080&amp;quality=96&amp;sign=9a85606ddf87f29b895adfca410caafc&amp;type=album\" style=\"margin-right: 30px; float: left;\" width=\"140\">
<div style=\"text-align: center;\"><b>Daredevil vol8 #6<br>
Перевод: Стимфалид<br>
Оформление: grey-hero<br>
</b><br>
<br>
<i>Доктор Стрендж пришел помочь Мэтту разобраться с назойливыми демонами, преследующими его из ада. Но большую часть работы Мэтту придется проделать самому...</i><br>
<br>
<a href=\"https://web-of-comics.3dn.ru/forum/41-1983-1\"><img src=\"http://web-of-comics.3dn.ru/skachat-2.jpg\"></a></div></div>
<div class=\"eDetails\" style=\"clear:both;\">
<div style=\"text-align: right;\">Текст новости: <a href=\"javascript:;\" rel=\"nofollow\" onclick=\"window.open('/index/8-87', 'up87', 'scrollbars=1,top=0,left=0,resizable=1,width=700,height=375'); return false;\">grey-hero</a> |
Дата: <span title=\"09:59\">21.03.2024</span> |
Просмотров: 786
| <a href=\"/news/daredevil_vol8_6/2024-03-21-2675#comments\">Комментарии (0)</a></div>
 </div></td></tr></tbody></table><div class=\"hr\"></div></div><div class=\"catPages1\" align=\"center\" style=\"clear:both;\" id=\"pagesBlock1\"><b class=\"swchItemA\"><span>1</span></b> <a class=\"swchItem\" href=\"/news/?page2\" onclick=\"spages('2', this);return false;\"><span>2</span></a> <a class=\"swchItem\" href=\"/news/?page3\" onclick=\"spages('3', this);return false;\"><span>3</span></a> <span class=\"swchItemDots\"><span>...</span></span> <a class=\"swchItem\" href=\"/news/?page213\" onclick=\"spages('213', this);return false;\"><span>213</span></a> <a class=\"swchItem\" href=\"/news/?page214\" onclick=\"spages('214', this);return false;\"><span>214</span></a>  <a class=\"swchItem swchItem-next\" href=\"/news/?page2\" onclick=\"spages('2', this);return false;\"><span>»</span></a></div></div>
\t\t<script>
\t\t\tvar container = document.getElementById('nativeroll_video_cont');

\t\t\tif (container) {
\t\t\t\tvar parent = container.parentElement;

\t\t\t\tif (parent) {
\t\t\t\t\tconst wrapper = document.createElement('div');
\t\t\t\t\twrapper.classList.add('js-teasers-wrapper');

\t\t\t\t\tparent.insertBefore(wrapper, container.nextSibling);
\t\t\t\t}
\t\t\t}
\t\t</script>
\t</div><!-- </body> --></div>
 <div class=\"clear\"></div>
 <!-- </middle> -->
 
 <!--U1BFOOTER1Z--></div>
{% endblock %}

", "woc/index.html.twig", "/var/www/html/templates/woc/index.html.twig");
    }
}
