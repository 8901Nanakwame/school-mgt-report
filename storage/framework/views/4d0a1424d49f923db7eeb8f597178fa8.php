<div>

    <h1>Pusher Test</h1>
    <p>
        Try publishing an event to channel <code>my-channel</code>
        with event name <code>my-event</code>.
    </p>

    <form  wire:submit="downloadPdf" >
       <div class="myForm">
       </div>
        <button type="submit">Download</button>
    </form>

    <div class="flex flex-col items-center justify-center min-h-screen gap-6">

        <div class="max-w-xs w-full h-40 flex items-center justify-center">
            <button class="border-2 border-gray-950 p-6 rounded-lg bg-white dark:bg-zinc-400" wire:click="downloadpdf( ) ">
                Download pdf
            </button>
        </div>

        
        <div id="event-box" class="hidden max-w-md w-full border-2 border-green-500 rounded-lg p-6 bg-green-50 dark:bg-green-900 text-center transition-all">
            <p class="text-xs uppercase font-bold text-green-600 dark:text-green-300 mb-2">Event Received ✅</p>
            <p id="event-message" class="text-lg font-semibold text-green-800 dark:text-green-100"></p>
        </div>



        
        <div id="loading-box" class="hidden max-w-md w-full border-2 border-yellow-400 rounded-lg p-6 bg-yellow-50 dark:bg-yellow-900 text-center">
            <p class="text-sm text-yellow-700 dark:text-yellow-200 animate-pulse">⏳ Generating PDF, please wait...</p>
        </div>

    </div>

</div>
<?php /**PATH C:\Users\Administrator\Herd\schoola\resources\views/livewire/pdf/PdfDownloader.blade.php ENDPATH**/ ?>