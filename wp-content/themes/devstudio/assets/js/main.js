/**
 * DevStudio — front-end entry (native ES module).
 *
 * Modules are resolved through the WordPress import map
 * (see inc/enqueue.php). Features initialize only when their markup
 * exists; page-specific modules are imported dynamically so other
 * pages never download them.
 */

import { initNavigation } from '@devstudio/navigation';

initNavigation();

if (document.querySelector('[data-portfolio-filter]')) {
	import('@devstudio/portfolio-filter').then(({ initPortfolioFilter }) => initPortfolioFilter());
}
