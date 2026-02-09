<!DOCTYPE html>
<!--[if IE 9]>    <html class="no-js lt-ie10" lang="ru-RU"> <![endif]-->
<!--[if gt IE 9]><!--> <html class="no-js" lang="ru-RU"> <!--<![endif]-->
<header id="header" class="to-move a13-horizontal header-type-one_line a13-normal-variant header-variant-one_line narrow no-tools sticky-no-hiding" itemtype="https://schema.org/WPHeader" itemscope>
    <div class="head">
        <div class="logo-container" itemtype="https://schema.org/Organization" itemscope><a class="logo normal-logo text-logo" href="{{ route('main_admin') }}" title="helper" rel="home" itemprop="url">helper</a></div>
        <nav id="access" class="navigation-bar" itemtype="https://schema.org/SiteNavigationElement" itemscope><!-- this element is need in HTML even if menu is disabled -->
            <div class="menu-container"><ul id="menu-main" class="top-menu with-effect menu--ferdinand opener-icons-on"><li id="menu-item-9" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-9 normal-menu"><a href="{{ route('admin_register') }}"><span><em>Добавить администратора</em></span></a></li>
                    <li id="menu-item-17" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-17 normal-menu"><a href="{{ route('create_new_post') }}"><span><em>Добавить должность</em></span></a></li>
                    <li id="menu-item-17" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-17 normal-menu"><a href="{{ route('create_new_equipment') }}"><span><em>Добавить оборудование</em></span></a></li>
                    <li id="menu-item-17" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-17 normal-menu"><a href="{{ route('all_messages') }}"><span><em>Все запросы</em></span></a></li>
                    <li id="menu-item-23" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-23 normal-menu"><a href="{{ route('answer') }}"><span><em>Мои ответы на вопросы</em></span></a></li>
                    <li id="menu-item-26" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-26 normal-menu"><a href="{{ route('equipment_lists') }}"><span><em>Оборудование</em></span></a></li>
                    <li id="menu-item-26" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-26 normal-menu"><a href="{{ route('create_new_equipment_type') }}"><span><em>Добавить новый тип оборудования</em></span></a></li>
                    <li id="menu-item-33" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-33 normal-menu"><a href="{{ route('admin_logout') }}"><span><em>Выйти</em></span></a></li>
                </ul></div>					</nav>
        <!-- #access -->
    </div>
</header>
