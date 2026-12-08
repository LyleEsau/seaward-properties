<?php
/**
 * The three isometric models (house, apartment block, warehouse with a truck),
 * drawn for the Seaward design. Each model is a stack of layers; CSS builds a
 * model by dropping its layers in bottom-up (--in) and lifts them away top-down
 * (--out). Windows (.seaward-model__win) light up in the Dusk scheme.
 *
 * Fixed markup: no dynamic values, so nothing here needs escaping.
 *
 * @package Seaward
 */

defined( 'ABSPATH' ) || exit;
?>
<svg class="seaward-model" viewBox="0 0 520 480" aria-hidden="true" focusable="false">
<ellipse cx="260" cy="318" rx="210" ry="64" fill="rgba(0,0,0,0.22)" class="seaward-model__shadow"></ellipse>
<polygon points="237.5,157.0 507.7,313.0 282.5,443.0 12.3,287.0" fill="rgba(255,255,255,0.14)" stroke="rgba(255,255,255,0.35)" stroke-width="1" stroke-linejoin="round"></polygon>
<g class="seaward-model__layer is-house" style="--in:0.45s;--out:0.55s">
<polygon points="237.5,192.1 431.1,303.9 282.5,389.7 88.9,277.9" fill="#D9DEE4" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="88.9,287.0 282.5,398.8 282.5,389.7 88.9,277.9" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="431.1,313.0 282.5,398.8 282.5,389.7 431.1,303.9" fill="#B9C1CA" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-house" style="--in:0.6s;--out:0.45s">
<polygon points="102.4,277.9 282.5,381.9 282.5,313.0 102.4,209.0" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="417.6,303.9 282.5,381.9 282.5,313.0 350.1,211.6 417.6,235.0" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-house" style="--in:0.75s;--out:0.35s">
<polygon class="seaward-model__win" points="118.1,262.3 145.2,277.9 145.2,246.7 118.1,231.1" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon points="158.7,310.4 178.9,322.1 178.9,268.8 158.7,257.1" fill="#5B4636" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="197.0,307.8 228.5,326.0 228.5,294.8 197.0,276.6" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="239.7,332.5 266.8,348.1 266.8,316.9 239.7,301.3" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="397.4,290.9 370.3,306.5 370.3,275.3 397.4,259.7" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="329.8,329.9 302.8,345.5 302.8,314.3 329.8,298.7" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="361.3,254.5 338.8,267.5 338.8,244.1 361.3,231.1" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-house" style="--in:0.9s;--out:0.15s">
<polygon points="160.9,102.4 359.1,216.8 435.6,243.3 237.5,128.9" fill="#454B55" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="160.9,102.4 359.1,216.8 282.5,331.7 84.4,217.3" fill="#2B3038" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="435.6,243.3 359.1,216.8 282.5,331.7 282.5,338.2 359.1,223.3 435.6,249.8" fill="#1D1D1F" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-house" style="--in:1.05s;--out:0.0s">
<polygon points="323.0,189.8 341.1,200.2 341.1,157.0 323.0,146.6" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="359.1,206.4 341.1,200.2 341.1,157.0 359.1,146.6" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="341.1,136.2 359.1,146.6 341.1,157.0 323.0,146.6" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-apartment" style="--in:0.45s;--out:0.75s">
<polygon points="248.7,202.5 419.9,301.3 271.3,387.1 100.1,288.3" fill="#D9DEE4" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="100.1,293.5 271.3,392.3 271.3,387.1 100.1,288.3" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="419.9,306.5 271.3,392.3 271.3,387.1 419.9,301.3" fill="#B9C1CA" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-apartment" style="--in:0.6s;--out:0.6s">
<polygon points="113.6,288.3 271.3,379.3 271.3,340.3 113.6,249.3" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="406.4,301.3 271.3,379.3 271.3,340.3 406.4,262.3" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="178.9,326.0 206.0,341.6 206.0,311.7 178.9,296.1" fill="#6E8BA3" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="127.2,287.0 160.9,306.5 160.9,285.7 127.2,266.2" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="224.0,342.9 257.7,362.4 257.7,341.6 224.0,322.1" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="388.3,301.3 352.3,322.1 352.3,301.3 388.3,280.5" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="325.3,337.7 289.3,358.5 289.3,337.7 325.3,316.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-apartment" style="--in:0.72s;--out:0.48s">
<polygon points="113.6,249.3 271.3,340.3 271.3,301.3 113.6,210.3" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="406.4,262.3 271.3,340.3 271.3,301.3 406.4,223.3" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="127.2,246.7 156.4,263.6 156.4,242.8 127.2,225.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="177.8,275.9 207.1,292.8 207.1,272.1 177.8,255.2" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="228.5,305.2 257.7,322.1 257.7,301.3 228.5,284.4" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="388.3,262.3 352.3,283.1 352.3,262.3 388.3,241.5" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="325.3,298.7 289.3,319.5 289.3,298.7 325.3,277.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon points="172.2,281.8 212.7,305.2 194.7,315.6 154.2,292.2" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,296.1 194.7,319.5 194.7,315.6 154.2,292.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,309.1 194.7,319.5 194.7,315.6 212.7,305.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,292.2 194.7,315.6 194.7,300.0 154.2,276.6" fill="rgba(180,210,235,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,305.2 194.7,315.6 194.7,300.0 212.7,289.6" fill="rgba(160,195,225,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-apartment" style="--in:0.84s;--out:0.36s">
<polygon points="113.6,210.3 271.3,301.3 271.3,262.3 113.6,171.3" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="406.4,223.3 271.3,301.3 271.3,262.3 406.4,184.3" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="127.2,207.7 156.4,224.6 156.4,203.8 127.2,186.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="177.8,236.9 207.1,253.8 207.1,233.0 177.8,216.2" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="228.5,266.2 257.7,283.1 257.7,262.3 228.5,245.4" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="388.3,223.3 352.3,244.1 352.3,223.3 388.3,202.5" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="325.3,259.7 289.3,280.5 289.3,259.7 325.3,238.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon points="172.2,242.8 212.7,266.2 194.7,276.6 154.2,253.2" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,257.1 194.7,280.5 194.7,276.6 154.2,253.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,270.1 194.7,280.5 194.7,276.6 212.7,266.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,253.2 194.7,276.6 194.7,261.0 154.2,237.6" fill="rgba(180,210,235,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,266.2 194.7,276.6 194.7,261.0 212.7,250.6" fill="rgba(160,195,225,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-apartment" style="--in:0.96s;--out:0.24s">
<polygon points="113.6,171.3 271.3,262.3 271.3,223.3 113.6,132.3" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="406.4,184.3 271.3,262.3 271.3,223.3 406.4,145.3" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="127.2,168.7 156.4,185.6 156.4,164.8 127.2,147.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="177.8,197.9 207.1,214.8 207.1,194.0 177.8,177.2" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="228.5,227.2 257.7,244.1 257.7,223.3 228.5,206.4" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="388.3,184.3 352.3,205.1 352.3,184.3 388.3,163.5" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="325.3,220.7 289.3,241.5 289.3,220.7 325.3,199.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon points="172.2,203.8 212.7,227.2 194.7,237.6 154.2,214.2" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,218.1 194.7,241.5 194.7,237.6 154.2,214.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,231.1 194.7,241.5 194.7,237.6 212.7,227.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,214.2 194.7,237.6 194.7,222.0 154.2,198.6" fill="rgba(180,210,235,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,227.2 194.7,237.6 194.7,222.0 212.7,211.6" fill="rgba(160,195,225,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-apartment" style="--in:1.08s;--out:0.12s">
<polygon points="113.6,132.3 271.3,223.3 271.3,184.3 113.6,93.3" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="406.4,145.3 271.3,223.3 271.3,184.3 406.4,106.3" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="127.2,129.7 156.4,146.6 156.4,125.8 127.2,108.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="177.8,158.9 207.1,175.8 207.1,155.0 177.8,138.2" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="228.5,188.2 257.7,205.1 257.7,184.3 228.5,167.4" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="388.3,145.3 352.3,166.1 352.3,145.3 388.3,124.5" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="325.3,181.7 289.3,202.5 289.3,181.7 325.3,160.9" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon points="172.2,164.8 212.7,188.2 194.7,198.6 154.2,175.2" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,179.1 194.7,202.5 194.7,198.6 154.2,175.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,192.1 194.7,202.5 194.7,198.6 212.7,188.2" fill="#AEB7C1" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="154.2,175.2 194.7,198.6 194.7,183.0 154.2,159.6" fill="rgba(180,210,235,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
<polygon points="212.7,188.2 194.7,198.6 194.7,183.0 212.7,172.6" fill="rgba(160,195,225,0.45)" stroke="#1D1D1F" stroke-width="1.0" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-apartment" style="--in:1.2s;--out:0.0s">
<polygon points="248.7,15.3 406.4,106.3 271.3,184.3 113.6,93.3" fill="#D9DEE4" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="113.6,93.3 271.3,184.3 271.3,175.2 113.6,84.2" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="406.4,106.3 271.3,184.3 271.3,175.2 406.4,97.2" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="293.8,98.5 329.8,119.3 329.8,98.5 293.8,77.7" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="356.8,103.7 329.8,119.3 329.8,98.5 356.8,82.9" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
<polygon points="320.8,62.1 356.8,82.9 329.8,98.5 293.8,77.7" fill="#C9D0D8" stroke="#1D1D1F" stroke-width="1.3" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-commercial" style="--in:0.45s;--out:0.75s">
<polygon points="261.9,164.6 467.7,283.4 256.2,405.5 50.4,286.7" fill="#D9DEE4" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="50.4,292.2 256.2,411.0 256.2,405.5 50.4,286.7" fill="#C3CAD2" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="467.7,288.9 256.2,411.0 256.2,405.5 467.7,283.4" fill="#B3BBC5" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<line x1="134.3" y1="260.3" x2="80.9" y2="291.1" stroke="rgba(255,200,60,0.9)" stroke-width="1.4"></line>
<line x1="191.4" y1="293.3" x2="138.1" y2="324.1" stroke="rgba(255,200,60,0.9)" stroke-width="1.4"></line>
<line x1="248.6" y1="326.3" x2="195.2" y2="357.1" stroke="rgba(255,200,60,0.9)" stroke-width="1.4"></line>
<line x1="305.7" y1="359.3" x2="252.4" y2="390.1" stroke="rgba(255,200,60,0.9)" stroke-width="1.4"></line>
</g>
<g class="seaward-model__layer is-commercial" style="--in:0.6s;--out:0.6s">
<polygon points="130.4,249.3 321.0,359.3 321.0,294.4 130.4,184.4" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="454.3,282.3 321.0,359.3 321.0,294.4 387.7,240.5 454.3,217.4" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<line x1="140.0" y1="254.8" x2="140.0" y2="189.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="149.5" y1="260.3" x2="149.5" y2="195.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="159.0" y1="265.8" x2="159.0" y2="200.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="168.5" y1="271.3" x2="168.5" y2="206.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="178.1" y1="276.8" x2="178.1" y2="211.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="187.6" y1="282.3" x2="187.6" y2="217.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="197.1" y1="287.8" x2="197.1" y2="222.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="206.7" y1="293.3" x2="206.7" y2="228.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="216.2" y1="298.8" x2="216.2" y2="233.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="225.7" y1="304.3" x2="225.7" y2="239.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="235.2" y1="309.8" x2="235.2" y2="244.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="244.8" y1="315.3" x2="244.8" y2="250.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="254.3" y1="320.8" x2="254.3" y2="255.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="263.8" y1="326.3" x2="263.8" y2="261.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="273.3" y1="331.8" x2="273.3" y2="266.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="282.9" y1="337.3" x2="282.9" y2="272.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="292.4" y1="342.8" x2="292.4" y2="277.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="301.9" y1="348.3" x2="301.9" y2="283.4" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="311.4" y1="353.8" x2="311.4" y2="288.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="444.8" y1="287.8" x2="444.8" y2="220.7" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="435.3" y1="293.3" x2="435.3" y2="224.0" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="425.8" y1="298.8" x2="425.8" y2="227.3" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="416.2" y1="304.3" x2="416.2" y2="230.6" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="406.7" y1="309.8" x2="406.7" y2="233.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="397.2" y1="315.3" x2="397.2" y2="237.2" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="387.7" y1="320.8" x2="387.7" y2="240.5" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="378.1" y1="326.3" x2="378.1" y2="248.2" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="368.6" y1="331.8" x2="368.6" y2="255.9" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="359.1" y1="337.3" x2="359.1" y2="263.6" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="349.5" y1="342.8" x2="349.5" y2="271.3" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="340.0" y1="348.3" x2="340.0" y2="279.0" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
<line x1="330.5" y1="353.8" x2="330.5" y2="286.7" stroke="rgba(29,29,31,0.12)" stroke-width="0.8"></line>
</g>
<g class="seaward-model__layer is-commercial" style="--in:0.75s;--out:0.45s">
<polygon points="145.7,258.1 187.6,282.3 187.6,232.8 145.7,208.6" fill="#B9C2CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<line x1="145.7" y1="250.4" x2="187.6" y2="274.6" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="145.7" y1="242.7" x2="187.6" y2="266.9" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="145.7" y1="235.0" x2="187.6" y2="259.2" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="145.7" y1="227.3" x2="187.6" y2="251.5" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="145.7" y1="219.6" x2="187.6" y2="243.8" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="145.7" y1="213.0" x2="187.6" y2="237.2" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<polygon points="202.8,291.1 244.8,315.3 244.8,265.8 202.8,241.6" fill="#B9C2CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<line x1="202.8" y1="283.4" x2="244.8" y2="307.6" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="202.8" y1="275.7" x2="244.8" y2="299.9" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="202.8" y1="268.0" x2="244.8" y2="292.2" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="202.8" y1="260.3" x2="244.8" y2="284.5" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="202.8" y1="252.6" x2="244.8" y2="276.8" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="202.8" y1="246.0" x2="244.8" y2="270.2" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<polygon points="260.0,324.1 301.9,348.3 301.9,298.8 260.0,274.6" fill="#B9C2CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<line x1="260.0" y1="316.4" x2="301.9" y2="340.6" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="260.0" y1="308.7" x2="301.9" y2="332.9" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="260.0" y1="301.0" x2="301.9" y2="325.2" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="260.0" y1="293.3" x2="301.9" y2="317.5" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="260.0" y1="285.6" x2="301.9" y2="309.8" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<line x1="260.0" y1="279.0" x2="301.9" y2="303.2" stroke="rgba(29,29,31,0.35)" stroke-width="0.8"></line>
<polygon class="seaward-model__win" points="435.3,268.0 340.0,323.0 340.0,296.6 435.3,241.6" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
<polygon points="435.3,293.3 412.4,306.5 412.4,285.6 435.3,272.4" fill="#6E8BA3" stroke="#1D1D1F" stroke-width="1.1" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-commercial" style="--in:0.9s;--out:0.3s">
<polygon points="192.4,127.8 392.4,243.2 463.9,218.5 263.8,103.0" fill="#5A616B" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="192.4,127.8 392.4,243.2 321.0,301.0 120.9,185.5" fill="#454B55" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<line x1="200.4" y1="132.4" x2="128.9" y2="190.1" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="208.4" y1="137.0" x2="136.9" y2="194.7" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="216.4" y1="141.6" x2="144.9" y2="199.4" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="224.4" y1="146.2" x2="152.9" y2="204.0" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="232.4" y1="150.8" x2="160.9" y2="208.6" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="240.4" y1="155.5" x2="168.9" y2="213.2" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="248.4" y1="160.1" x2="176.9" y2="217.8" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="256.4" y1="164.7" x2="184.9" y2="222.5" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="264.4" y1="169.3" x2="192.9" y2="227.1" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="272.4" y1="173.9" x2="200.9" y2="231.7" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="280.4" y1="178.6" x2="208.9" y2="236.3" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="288.4" y1="183.2" x2="216.9" y2="240.9" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="296.4" y1="187.8" x2="224.9" y2="245.6" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="304.4" y1="192.4" x2="232.9" y2="250.2" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="312.4" y1="197.1" x2="240.9" y2="254.8" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="320.4" y1="201.7" x2="248.9" y2="259.4" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="328.4" y1="206.3" x2="257.0" y2="264.0" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="336.4" y1="210.9" x2="265.0" y2="268.7" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="344.4" y1="215.5" x2="273.0" y2="273.3" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="352.4" y1="220.1" x2="281.0" y2="277.9" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="360.4" y1="224.8" x2="289.0" y2="282.5" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="368.4" y1="229.4" x2="297.0" y2="287.1" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="376.4" y1="234.0" x2="305.0" y2="291.8" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<line x1="384.4" y1="238.6" x2="313.0" y2="296.4" stroke="rgba(255,255,255,0.18)" stroke-width="0.8"></line>
<polygon points="214.3,156.2 237.1,169.4 210.5,191.0 187.6,177.8" fill="rgba(200,225,245,0.75)" stroke="#1D1D1F" stroke-width="0.9" stroke-linejoin="round"></polygon>
<polygon points="271.4,189.2 294.3,202.4 267.6,224.0 244.8,210.8" fill="rgba(200,225,245,0.75)" stroke="#1D1D1F" stroke-width="0.9" stroke-linejoin="round"></polygon>
<polygon points="328.6,222.2 351.5,235.4 324.8,257.0 301.9,243.8" fill="rgba(200,225,245,0.75)" stroke="#1D1D1F" stroke-width="0.9" stroke-linejoin="round"></polygon>
<polygon points="463.9,218.5 392.4,243.2 321.0,301.0 321.0,305.4 392.4,247.7 463.9,222.9" fill="#1D1D1F" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
</g>
<g class="seaward-model__layer is-commercial" style="--in:1.1s;--out:0.0s">
<polygon points="143.8,336.2 170.5,351.6 170.5,345.0 143.8,329.6" fill="#2B3038" stroke="#1D1D1F" stroke-width="1" stroke-linejoin="round"></polygon>
<polygon points="229.5,317.5 170.5,351.6 170.5,345.0 229.5,310.9" fill="#2B3038" stroke="#1D1D1F" stroke-width="1" stroke-linejoin="round"></polygon>
<polygon points="202.8,257.0 229.5,272.4 185.7,297.7 159.0,282.3" fill="#E3E8EE" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="229.5,310.9 185.7,336.2 185.7,297.7 229.5,272.4" fill="#FFFFFF" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="159.0,320.8 185.7,336.2 185.7,297.7 159.0,282.3" fill="#D3D9E0" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="185.7,336.2 170.5,345.0 170.5,319.7 185.7,310.9" fill="#0071E3" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon points="143.8,329.6 170.5,345.0 170.5,319.7 143.8,304.3" fill="#005BB8" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
<polygon class="seaward-model__win" points="143.8,318.6 170.5,334.0 170.5,323.0 143.8,307.6" fill="#9FB7CC" stroke="#1D1D1F" stroke-width="0.9" stroke-linejoin="round"></polygon>
<polygon points="159.0,295.5 185.7,310.9 170.5,319.7 143.8,304.3" fill="#3D86D6" stroke="#1D1D1F" stroke-width="1.2" stroke-linejoin="round"></polygon>
</g>
</svg>