
<?php $uri = service('uri'); if($uri->getSegment(1) == 'login' || $uri->getSegment(1) == 'Login' || $uri->getSegment(1) == ''): ?>
	<footer class="animated-footer">
	  <div class="footer-content">
	    <p class="footer-text">LinkUp. Real-time Chat & Video Communication Platform</p>
	  </div>
	</footer>
	<style>
		.animated-footer {
			background: linear-gradient(90deg, #004a8a 0%, #0066b3 50%, #00447a 100%);
			padding: 15px 0;
			text-align: center;
			overflow: hidden;
			position: relative;
			width: 100%;
			flex-shrink: 0;
		}

		.animated-footer::before {
			content: '';
			position: absolute;
			top: 0;
			left: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
			animation: shimmer 3s infinite;
		}

		.animated-footer::after {
			content: '';
			position: absolute;
			top: 0;
			right: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(0,255,255,0.2), transparent);
			animation: shimmerRight 4s infinite;
		}

		@keyframes shimmer {
			0% {
				left: -100%;
			}
			100% {
				left: 100%;
			}
		}

		@keyframes shimmerRight {
			0% {
				right: -100%;
			}
			100% {
				right: 100%;
			}
		}

		.footer-content {
			position: relative;
			z-index: 1;
		}

		.footer-text {
			color: white;
			font-size: 14px;
			font-weight: 500;
			margin: 0;
			letter-spacing: 0.5px;
			animation: fadeInUp 1s ease-out;
			text-shadow: 0 2px 4px rgba(0,0,0,0.2);
		}

		@keyframes fadeInUp {
			from {
				opacity: 0;
				transform: translateY(10px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}
	</style>
<?php endif ?>

<!-- End your project here-->

	<!-- MDB -->
    <script type="text/javascript" src="<?= base_url('js/mdb.min.js') ?>"></script>

  </body>
</html>
