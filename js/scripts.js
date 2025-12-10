// $ di js == memanggil 'JQuery'
$(document).ready(function() {
    $("#button-search").hide();

    // event ketika keyword ditulis
    $("#keyword").on("keyup", function() {
        // munculkan icon loading
        $(".loader").show();


        // ajax menggunakan load
        // $("#container").load("ajax/movies.php?keyword=" + $("#keyword").val()); 
        
        // $.get()
        $.get("ajax/movies.php?keyword=" + $("#keyword").val(), function(data) {

            $("#container").html(data);
            $("loader").hide();
        })
    });



});
