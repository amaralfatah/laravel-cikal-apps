<div class="btn-group">
    <button href="#" class="table-fix-button btn btn-info dropdown-toggle btn-xs"
            data-toggle="dropdown"
            id='test'
            aria-expanded="false">
        <i class="fal fa-bars"></i>
        <span></span><span class="sr-only"></span>
    </button>

    <div class="dropdown-menu dropdown-menu-left">

        {{--        @if(!blank($row->attachments))--}}
        {{--            <div class="dropdown-divider"></div>--}}
            <a class="btn text-center btn-block btn-primary"
               href="{{ action([\Modules\Budgeting\Http\Controllers\BudgetingController::class, 'downloads'], ['id' => $row->id]) }}"
               target='_blank'
            >
                <i class="fa fa-plus"></i>
                Download Request
            </a>
        {{--        @endif--}}
    </div>
</div>

<script>

    $('.table-fix-button').click(function (e) {
        dropmenuPostion(e);
    })

    //console.log(dropdownMenu);
    let dropdownMenu;
    let i = 0
    let newDropDown;

    function dropmenuPostion(e) {
        console.log('dsa')
        // hold onto the drop down menu
        /* var dropdownMenu; */

        // and when you show it, move it to the body


        // grab the menu
        dropdownMenu = $(e.target).parent().parent().find('.dropdown-menu');
        $(e.target).parent().parent().on('show.bs.dropdown', function () {
            console.log('hidden')
            $('body').append(dropdownMenu.addClass('dropdown-clone').detach());
        });

        $(e.target).parent().parent().on({
            "hidden.bs.dropdown": function () {
                console.log('das')
                console.log('sda', dropdownMenu)
                $(e.target).append(dropdownMenu.removeClass('dropdown-clone').detach());
                dropdownMenu.hide();
                $('.dropdown-clone').remove();
            }
        });

        // // detach it and append it to the body
        $('body').append(dropdownMenu.addClass('dropdown-clone').detach());

        // grab the new offset position
        var eOffset = $(e.target).offset();

        // make sure to place it where it would normally go (this could be improved)
        dropdownMenu.css({
            'display': 'block',
            'top': eOffset.top + $(e.target).outerHeight(),
            'left': eOffset.left - 0
        });


        // and when you hide it, reattach the drop down, and hide it normally

        // $(window).on('hide.bs.dropdown', function(e) {
        //
        //     if(dropdownMenu.length > 0){
        //         console.log('sda', dropdownMenu)
        //         $(e.target).append(dropdownMenu.removeClass('dropdown-clone').detach());
        //         dropdownMenu.hide();
        //         $('.dropdown-clone').remove();
        //         console.log($(e.target))
        //     }
        //
        // });
    }
</script>