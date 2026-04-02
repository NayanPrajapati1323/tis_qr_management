<style>
    /* Custom CSS for User and Company Thumbnails */
    /* Target the image inside the dropzone container and mainThumbnail label */
    .dropzone-container .mainThumbnail img {
        width: 150px !important;
        height: 150px !important;
        object-fit: cover !important;
        border-radius: 50% !important; /* Make it circular */
        border: 2px dashed #ccc !important;
        margin: 0 !important; /* Remove margin to align left/default */
        display: inline-block !important; /* Ensure it respects text-align */
    }

    /* Target the container to align content to the left */
    .dropzone-container {
        text-align: left !important; 
    }
    
    /* Ensure the button has some spacing if needed */
    .dropzone-container .btn-primary {
        margin-top: 10px;
        display: inline-block;
    }
    
    /* Override existing mainThumbnail styles to allow auto sizing based on child img */
    .mainThumbnail {
        width: auto !important;
        height: auto !important;
        border: none !important;
        display: block !important; /* Block to put button on new line naturally, or inline-block */
        margin-bottom: 0px !important;
    }
</style>