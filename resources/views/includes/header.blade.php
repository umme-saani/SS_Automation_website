<header>
    <div class="menuCustom">
        <div class="header-gear top-gear">
            <img src="{{ URL::asset('assets/images/gear2.png') }}">
        </div>
        <div class="header-gear bottom-gear">
            <img src="{{ URL::asset('assets/images/gear4.png') }}">
        </div>
        <div class="left-header shape-left">
            <img src="{{ URL::asset('assets/images/menu-shape-left-v1.svg') }}">
        </div>
        <div class="left-header shape-right">
            <img src="{{ URL::asset('assets/images/menu-shape-right-v1.svg') }}">
        </div>
        <div class="manheader">
            <div class="logo">
                <img src="{{ URL::asset('assets/images/heaserlogo.png') }}">
            </div>
            <div class="gate">
                <a href="javascript:;" class="close btan"><img src="{{ URL::asset('assets/images/close.png') }}"> CLOSE</a>
            </div>
        </div>

        {{ render_voyager_menu('main_menu', 'menus.header') }}
    </div>
    <div class="manheader"> 
        <div class="logo">
            <a href="{{route('home')}}">
                <img src="{{ URL::asset('assets/images/logo.png') }}" alt="SS Automation Solutions PVT. LTD.">
            </a>
        </div> 
        <div class="gate get-in-touch-cta">
            <a href="javascript:;" class="btan">GET IN TOUCH</a>
        </div>
    </div>
    <div class="menuhumbrger">
        <button class="hamburger-menu">
            <span class="menuText">Menu</span>
             <span class="hamburger-menu-span"></span>
             <span class="hamburger-menu-span2"></span>
         </button>
    </div>
    </header>