$(document).ready(function(){

    /* select2 de tipos de producto */
    $(".tipo_producto").select2({
        placeholder: 'Seleccione una opción',
        theme: 'bootstrap4',
        width: '100%'
    });

    // $("#cantidad_plato").slider({
    //     ticks: [15000,20000,30000,40000,50000,60000],
    //     ticks_labels: ['$15000', '$20000', '$30000', '$40000', '$50000', '$60000'],
    //     ticks_snap_bounds: 30
    // });

});
