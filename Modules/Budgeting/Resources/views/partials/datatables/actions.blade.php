<div class="btn-group">
    <button href="#" class="table-fix-button btn btn-info dropdown-toggle btn-xs" data-toggle="dropdown"
        id='test' aria-expanded="false">
        <i class="fal fa-bars"></i>
        <span></span><span class="sr-only"></span>
    </button>

    <div class="dropdown-menu dropdown-menu-left">
        @php
            $approvedByCreator = $row->approval_status_id_creator == \App\Enums\ApprovalStatusEnum::APPROVED;
            $approvedByOwner = $row->approval_status_id_owner == \App\Enums\ApprovalStatusEnum::APPROVED;
        @endphp

        @if ($approvedByCreator && $approvedByOwner)
            <a class="btn text-center btn-block btn-primary"
                href="{{ action([\Modules\Budgeting\Http\Controllers\BudgetingController::class, 'downloads'], ['id' => $row->id]) }}"
                target='_blank'>
                <i class="fa fa-plus"></i>
                Download Request
            </a>
        @else
            <button class="btn text-center btn-block btn-primary" href="#" target='_blank' disabled>
                <i class="fa fa-plus"></i>
                Download Request
            </button>
            <div style="display: flex; align-items: center; justify-content: center; gap: 5px; margin-top: 8px;">
                @show_tooltip('The budget request must first be approved by both the creator and the owner before it can
                be downloaded.')
                <p class="text-sm" style="margin: 0;">Download not allowed</p>
            </div>
        @endif
    </div>
</div>

<style>

</style>

<script>
    $('.table-fix-button').click(function(e) {
        // dropmenuPostion(e);
    })

    // let dropdownMenu;
    // let i = 0
    // let newDropDown;

    // function dropmenuPostion(e) {
    //     // grab the menu
    //     dropdownMenu = $(e.target).parent().parent().find('.dropdown-menu');
    //     $(e.target).parent().parent().on('show.bs.dropdown', function() {
    //         console.log('hidden')
    //         $('body').append(dropdownMenu.addClass('dropdown-clone').detach());
    //     });

    //     $(e.target).parent().parent().on({
    //         "hidden.bs.dropdown": function() {
    //             $(e.target).append(dropdownMenu.removeClass('dropdown-clone').detach());
    //             dropdownMenu.hide();
    //             $('.dropdown-clone').remove();
    //         }
    //     });

    //     // // detach it and append it to the body
    //     $('body').append(dropdownMenu.addClass('dropdown-clone').detach());

    //     // grab the new offset position
    //     var eOffset = $(e.target).offset();

    //     // make sure to place it where it would normally go (this could be improved)
    //     dropdownMenu.css({
    //         'display': 'block',
    //         'top': eOffset.top + $(e.target).outerHeight(),
    //         'left': eOffset.left - 0
    //     });


    //     // and when you hide it, reattach the drop down, and hide it normally

    //     // $(window).on('hide.bs.dropdown', function(e) {
    //     //
    //     //     if(dropdownMenu.length > 0){
    //     //         console.log('sda', dropdownMenu)
    //     //         $(e.target).append(dropdownMenu.removeClass('dropdown-clone').detach());
    //     //         dropdownMenu.hide();
    //     //         $('.dropdown-clone').remove();
    //     //         console.log($(e.target))
    //     //     }
    //     //
    //     // });
    // }
</script>
