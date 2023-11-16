$(document).on('change', '#business_entities_id', function() {
                 console.log('sutes clicked')
                getSites();
            });

         function getSites() {
                var data = {
                    entities_id : $("#business_entities_id").val()
                };

                $.ajax({
                    method: 'GET',
                    url: '/business-entities/get-entities',
                    dataType: 'html',
                    data: data,
                    success: function(result) {
                        $('select#business_sites').html(result);
                    }
                });
            }