$(document).ready(function() {

    function manejarAudioClick(button) {
        
        var audioId = $(button).data('audio-id');
        var audio   = document.getElementById('audio-' + audioId);

        if (!audio) return;

        // Pausar todos los demás audios
        $('audio').each(function() {

            if (this.id !== 'audio-' + audioId) this.pause();
            
        });

        // Reproducir o pausar el audio seleccionado
        if (audio.paused) {

            audio.play();
            $(button).val('Pause');

        }//if
        else {

            audio.pause();
            $(button).val('Play');

        }//else

    }//manejarAudioClick

    // Evento para cualquier botón .btn dentro de la página
    $(document).on('click', '.btn', function() {
        
        manejarAudioClick(this);

    });//on

    $(document).on('ended', 'audio', function() {

        var audioId = $(this).attr('id').split('-')[1];
        $('input[data-audio-id="' + audioId + '"]').val('Play');

    });//on

});//ready