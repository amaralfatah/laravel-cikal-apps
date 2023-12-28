<div class="" id="tab-nav">
    <div class=" w-full flex items-center justify-center mb-4 rounded ">
        <div class=" p-2">

            <div class="tab-group mb-4">
                <div class=" tab-nav navbar-company">
                    <div direction="row" wrap="nowrap" class="tab-item-div">
                        @foreach(($lists ?? []) as $list)
                        <a href="{{$list->action ?? '#'}}" class="tab-item {{$loop->index == 0 ?'active' : ''}}" onclick="setActive(this)" data-id="{{$list['id'] ?? ''}}" id="{{$list->id ??'item-nav-'. $loop->index}}">{{$list['name']}} </a>
                        @endforeach
                    </div>
                    <div class=" tab-collapse-button-div">
                        <div class="tab-collapse-button " data-collapse="tab-collapse-div" onclick="collapseNavButton(this)">
                            @if(count($lists) >= 9)
                            <div class="dot-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            @endif
                        </div>
                        <div class="tab-collapse-div tab-collapse-item">
                            @foreach(($lists ?? []) as $list)
                                <a href="{{$list->action ?? '#'}}" class="tab-item" onclick="setActive(this)" data-id="{{$list['id'] ?? ''}}" id="{{$list->id ??'item-nav-coll'. $loop->index}}">{{$list['name']}} </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <script>

        window.addEventListener('click', function(e){
            if (document.getElementById('tab-nav').contains(e.target)){
            } else{
                let classNames = document.getElementsByClassName('tab-collapse-div')
                collapseAction(classNames, false)
            }
        });

        function collapseAction(classNames, toggle){
            for (var i = 0; i < classNames.length; i ++) {
                if(toggle){
                    classNames[i].classList.toggle("tab-collapse-item")
                    classNames[i].classList.toggle("show-collapse-item");
                } else{

                    if (classNames[i].classList.contains("show-collapse-item")){
                        classNames[i].classList.toggle("tab-collapse-item")
                        classNames[i].classList.toggle("show-collapse-item");
                    }
                }
            }
        }
        function collapseNavButton(el){
            let classNames = el.getAttribute('data-collapse')

            classNames = document.getElementsByClassName(classNames)
            collapseAction(classNames, true)

        }
        function setActive(el){
            const id = el.getAttribute('id')
            let classNames = document.getElementsByClassName('tab-item')
            let reportRange = document.getElementById('report_range')

            let detail = document.getElementsByClassName('tab-item-detail')
            var width = (window.innerWidth > 0) ? window.innerWidth : screen.width;
            for (var i = 0; i < classNames.length; i ++) {

                if( el.getAttribute('id') ==  classNames[i].getAttribute('id')){
                    el.classList.toggle("active")
                    if(typeof reportRange !== 'undefined' && (reportRange ?? false) ){
                        console.log(reportRange);
                        reportRange.value = el.getAttribute('data-id')
                    }
                    if(typeof detail[i] !== 'undefined' && (detail[i] ?? false) ){
                        detail[i].classList.toggle("hidden")
                    }
                } else{
                    if( classNames[i].classList.contains('active')){
                        classNames[i].classList.toggle("active")
                        if(typeof detail[i] !== 'undefined'){
                            detail[i].classList.toggle("hidden")
                        }
                    }
                }
            }

        }
    </script>

    <style>
        .tab-group> .navbar-company > div:last-child > div:last-child {
            /*border-right: #fea431;*/
            /*border-top: #fea431;*/
            padding: 0px;
            right: -1px;
            z-index: 99;
        }

        .tab-group> .navbar-company {
            position: relative;
        }

        .tab-nav {
            background: rgb(255, 255, 255);
            display: flex;
            box-sizing: border-box;
            width: 100%;
            /*border: 1px solid rgb(218, 218, 218);*/
        }


        .tab-group> .navbar-company > div:first-child {
            position: static;
            width: 100%;
        }

        .tab-item-div {
            position: relative;
            height: 43px;
            max-height: 43px;
            box-sizing: border-box;
            overflow: hidden;
            flex-wrap: wrap;
            width: auto;
        }

        .tab-item-div {
            display: flex;
            flex-flow: row;
            justify-content: left;
            align-items: flex-start;
            padding: 0px;
            margin: 0px;
        }

        /* sc-crXcEl sc-a351a00b-1 tab-item tab-item */

        .tab-item-div a{
            /*border-left: 1px solid rgb(218, 218, 218);*/
        }

        /* sc-crXcEl sc-a351a00b-1 tab-item tab-item */
        @media  screen and (min-width: 1024px) {
            .tab-group> .navbar-company > div:first-child > a {
                width: calc((100% ) / 8) !important;
            }

            .show-collapse-item a:nth-child(-n+8) {
                display: none;
            }

        }


        @media  screen and (min-width: 768px) and (max-width: 1021px) {
            .tab-group> .navbar-company > div:first-child > a {
                width: calc((100% ) / 6);
            }
            .show-collapse-item a:nth-child(-n+6) {
                display: none;
            }
        }

        @media  screen and (min-width: 425px) and (max-width: 768px){
            .tab-group> .navbar-company > div:first-child > a {
                width: calc((100% ) / 4);
            }
            .show-collapse-item a:nth-child(-n+4) {
                display: none;
            }
        }

        @media  screen and (min-width: 320px) and (max-width: 425px) {
            .tab-group> .navbar-company > div:first-child > a {
                width: calc((100% ) / 3)  ;
            }
            .show-collapse-item a:nth-child(-n+3) {
                display: none;
            }
        }

        @media  screen and (min-width: 0px)  and (max-width: 320px) {
            .tab-group> .navbar-company > div:first-child > a {
                width: calc((100%)/ 2);
            }
            .show-collapse-item a:nth-child(-n+2) {
                display: none;
            }
        }

        .tab-collapse-item a {
            display: none;
        }

        .tab-group> .navbar-company > div:first-child > a {
            flex: 1 0 auto;
        }


        .tab-item-div > a:first-child {
            border-left: unset;
        }


        .tab-item {
            cursor: pointer;
            text-transform: capitalize;
            color: #fea431;

            font-size: 14px;
            font-weight: normal;
            line-height: 40px;
            text-align: center;
            padding: 0px 12px;
            margin: 0px;
        }

        .tab-item.active{
            /*color: white;*/
            /*background-color: #fea431;*/

            border-bottom: 3px solid #fea431;
        }

        /*.tab-item.active::before{*/
        /*    content: " ";*/
        /*    position: absolute;*/

        /*    width: 47px;*/
        /*    background-color: red;*/
        /*    margin: auto;*/
        /*    top: 0;*/
        /*    height: 5px;*/
        /*    transform: translate(-71px, 39px);*/
        /*}*/

        [role=button], a, area, button, input:not([type=range]), label, select, summary, textarea {
            touch-action: manipulation;
        }

        a {

            text-decoration: none;
            background-color: transparent;
            outline: none;
            cursor: pointer;
            transition: color .3s;
            -webkit-text-decoration-skip: objects;
        }


        .tab-collapse-button-div {
            position: relative;
        }

        *, :after, :before {
            box-sizing: border-box;
        }

        user agent stylesheet
        div {
            display: block;
        }


        .tab-group> .navbar-company > div:last-child > div:first-child {
            border-right: none;
        }

        .tab-collapse-button {
            border-width: 0px 0px 0px 1px;
            border-color: rgb(218, 218, 218);
            border-style: solid;
            cursor: pointer;
        }

        *, :after, :before {
            box-sizing: border-box;
        }

        user agent stylesheet
        div {
            display: block;
        }


        .dot-icon {
            display: flex;
            -webkit-box-align: center;
            align-items: center;
            -webkit-box-pack: center;
            justify-content: center;
            width: 50px;
            height: 40px;
        }

        .dot-icon > span {
            width: 5px;
            height: 5px;
            margin: 2px;
            border-radius: 50%;
            border: 1px solid rgb(150, 150, 150);
        }


        .tab-group> .navbar-company > div:last-child > div:last-child {
            border-right: 1px solid rgb(218, 218, 218);
            border-top: 1px solid rgb(218, 218, 218);
            padding: 0px;
            right: -1px;
            z-index: 99;
        }

        .tab-collapse-item {
            position: absolute;
            right: 0px;
            height: 0px;
            opacity: 0;
            visibility: hidden;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgb(203, 203, 203);
            border-bottom: 1px solid rgb(203, 203, 203);
            border-left: 1px solid rgb(203, 203, 203);
            border-image: initial;
            border-top: none;
            padding: 10px 0px;
            transition: all 0.2s ease-in-out 0s;
            z-index: 5;
        }


        .tab-collapse-item > a:first-child {
            border-left: unset;
        }



        .tab-collapse-item > a {

            text-decoration: none;
            color: rgb(102, 102, 102);
            cursor: pointer;
            border-left: unset;
            text-align: right;
            width: 100%;
        }
        
        .show-collapse-item{
                width: 200px;
                position: absolute;
                right: 0px;
                display: flex;
                flex-direction: column;
                border-right: 1px solid rgb(203, 203, 203);
                border-bottom: 1px solid rgb(203, 203, 203);
                border-left: 1px solid rgb(203, 203, 203);
                border-image: initial;
                border-top: none;
                padding: 10px 0px;
                transition: all 0.2s ease-in-out 0s;
                z-index: 5;
                background-color: rgb(255, 255, 255);
                height: auto;
                opacity: 1;
                visibility: visible;
        }




    </style>
