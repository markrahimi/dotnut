<?php /* Home brand logo: one SVG that plays the intro, then docks into the header. */ defined( "ABSPATH" ) || exit; ?>
  <a href="#top" class="brand" id="brand" aria-label="<?php echo esc_attr( get_bloginfo( "name" ) ); ?>, back to top">
    <svg class="brand-svg" viewBox="230 190 1440 610" role="img" aria-labelledby="brandTitle">
      <title id="brandTitle">Dot Nut</title>
      <!-- Intro: the pistachio blob fills the screen, shrinks onto the dot and turns into it. -->
      <g class="lg-blob" id="lgBlob" aria-hidden="true"><path transform="translate(210.27 324.27) scale(0.34)" d="M152.6,63.68c17.11.16,35.19,3.16,52.44,6.7,56.31,11.55,67.52,14.8,111.78-8.69,44.15-25.71,90.22-47.52,129.6-27.76,45.01,22.58,51.02,54.14,37.02,101.82-9.48,41.43-20.53,63.91,18.53,92.57,50.9,28.13,133.63,92.31,87.94,157.38-22.16,27.3-64.88,36.11-72.75,72.33-8.47,38.96,23.43,51.65,25.75,67.85,9.06,37.23-12.14,82.91-52.85,91.39-44.16,9.21-72.37-31.36-182.49,48.27-91.58,66.21-93.21-64.45-148.29-90.62-37.63-22.12-88.88-5.95-119.38-60.16-41.47-73.72,2.5-106.8,45.26-139.74,27.81-21.42,46.15-63.13,1.7-103.35-35.58-32.18-64.38-75.88-64.38-110.11C22.48,119.2,45.65,59.98,152.6,63.68Z"/></g>
      <g class="lg-part lg-dot" id="lgDot"><circle class="lg-dot-fill" cx="316.64" cy="445.02" r="78.64"/></g>
      <g class="lg-part lg-n1" id="lgN1"><rect x="483.47" y="207.54" width="161.45" height="320.35"/></g>
      <g class="lg-part lg-n2" id="lgN2"><rect x="729.6" y="170.19" width="20.73" height="275.4" transform="translate(10.68 640.28) rotate(-47.09)"/></g>
      <g class="lg-part lg-n3" id="lgN3"><rect x="818.3" y="207.54" width="161.45" height="320.35"/></g>
      <g class="lg-part lg-u" id="lgU"><path d="M1205.69,207.55v162.99h-34.87v-162.99h-156.74l-.36,165.56s4.15,155.26,174.36,154.79c178.27-.26,174.36-154.79,174.36-154.79l.36-165.56h-157.11Z"/></g>
      <g class="lg-part lg-t1" id="lgT1"><rect x="1395.15" y="206.5" width="265.42" height="20.73"/></g>
      <g class="lg-part lg-t2" id="lgT2"><rect x="1447.13" y="207.54" width="161.45" height="320.35"/></g>
      <g class="lg-part lg-text" id="lgText"><text x="483.47" y="739.09">DOT NUT</text></g>
      <path class="lg-swoosh" id="lgSwoosh" pathLength="1" d="M478,782 C600,770 760,768 1010,774" />
    </svg>
  </a>
