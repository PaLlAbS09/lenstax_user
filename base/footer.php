<style>
    /* Enhanced Heart Animation for Dark Mode */
    body.dark-layout footer .feather,
    body.dark-mode-active footer .feather,
    body.glass-dark-mode footer .feather {
        color: #ff1744 !important; 
        text-shadow: 0 0 8px #ff1744, 0 0 15px #d500f9; 
        animation: heart-beat-glow 1.5s infinite ease-in-out;
        display: inline-block;
    }
    .copyright-text{color: #626262;}

    @keyframes heart-beat-glow {
        0% { transform: scale(1); opacity: 1; filter: hue-rotate(0deg); }
        50% { transform: scale(1.4); opacity: 0.7; filter: hue-rotate(-60deg); text-shadow: 0 0 20px #ff1744; }
        100% { transform: scale(1); opacity: 1; filter: hue-rotate(0deg); }
    }
</style>
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/> -->
<footer class="footer footer-static footer-light copyright-text">
	<p class="clearfix blue-grey lighten-2 mb-0">
		<span class="float-md-left d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2019<a class="text-bold-800 grey darken-2" href="https://1.envato.market/pixinvent_portfolio" target="_blank">Pixinvent,</a>All rights Reserved</span><span class="float-md-right d-none d-md-block">Hand-crafted & Made with <i class="feather icon-heart"></i></span>
		<button class="btn btn-primary btn-icon scroll-top" type="button"><i class="feather icon-arrow-up"></i></button>
	</p>
</footer>