<?php
$motifByPage = array(
  'product-leadership' => 'direction',
  'design-leadership' => 'network',
  'design-maturity' => 'layers',
  'org-change' => 'transition',
  'product-innovation' => 'branching',
  'ai-emerging-tech' => 'ai-systems',
  'raising-design-maturity' => 'diagnostic',
  'scaling-capability-through-career-frameworks' => 'framework',
  'building-better-delivery-systems' => 'delivery',
  'hiring-coaching-and-team-development' => 'hiring',
  'product-strategy-and-product-market-fit' => 'fit',
  'speaking-facilitation-and-leadership' => 'facilitation'
);
$pageUid = strtolower($cardPage->uid());
$motif = isset($motifByPage[$pageUid]) ? $motifByPage[$pageUid] : 'direction';
?>
<div class="services-carousel__card-art" aria-hidden="true">
  <svg viewBox="0 0 128 80" role="presentation" focusable="false" data-motif="<?= html($motif) ?>">
    <?php if($motif === 'direction'): ?>
      <circle class="card-motif__line" cx="64" cy="40" r="24" stroke-dasharray="2 6" />
      <circle class="card-motif__line" cx="64" cy="40" r="13" />
      <path class="card-motif__line" d="M18 40h29m34 0h29M64 7v20m0 26v20" />
      <circle class="card-motif__accent" cx="64" cy="40" r="5" />
    <?php elseif($motif === 'network'): ?>
      <path class="card-motif__line" d="m33 54 25-29 34 8-4 29-36 5zM58 25l30 37M33 54l55-21M52 67l6-42" />
      <circle class="card-motif__accent" cx="33" cy="54" r="6" />
      <circle class="card-motif__accent" cx="58" cy="25" r="6" />
      <circle class="card-motif__accent" cx="92" cy="33" r="6" />
      <circle class="card-motif__accent" cx="88" cy="62" r="6" />
      <circle class="card-motif__accent" cx="52" cy="67" r="6" />
    <?php elseif($motif === 'layers'): ?>
      <path class="card-motif__line" d="m24 26 40-16 40 16-40 17zM24 40l40 17 40-17M24 54l40 17 40-17" />
      <path class="card-motif__accent" d="m48 27 16-7 17 7-17 8z" />
    <?php elseif($motif === 'transition'): ?>
      <path class="card-motif__line" d="M18 55h27c12 0 15-30 29-30h35M81 17l10 8-10 8" />
      <circle class="card-motif__line" cx="24" cy="27" r="7" />
      <circle class="card-motif__line" cx="41" cy="43" r="5" />
      <circle class="card-motif__accent" cx="64" cy="55" r="6" />
      <rect class="card-motif__accent" x="91" y="47" width="14" height="14" rx="3" />
    <?php elseif($motif === 'branching'): ?>
      <path class="card-motif__line" d="M24 40h27m0 0c18 0 15-23 34-23h19m-53 23c18 0 15 23 34 23h19" />
      <rect class="card-motif__accent" x="15" y="31" width="18" height="18" rx="4" />
      <circle class="card-motif__accent" cx="107" cy="17" r="7" />
      <rect class="card-motif__line" x="99" y="55" width="16" height="16" rx="3" />
      <path class="card-motif__line" d="M83 32h13v16H83z" />
    <?php elseif($motif === 'ai-systems'): ?>
      <circle class="card-motif__accent" cx="43" cy="27" r="10" />
      <path class="card-motif__line" d="M24 66c2-14 9-22 19-22s17 8 19 22M62 34h19l9-10m-9 10 9 10m-9-10v22h18" />
      <circle class="card-motif__line" cx="97" cy="21" r="6" />
      <circle class="card-motif__accent" cx="97" cy="44" r="5" />
      <rect class="card-motif__line" x="91" y="56" width="12" height="12" rx="3" />
    <?php elseif($motif === 'diagnostic'): ?>
      <path class="card-motif__line" d="M20 64h88M28 64V48h13v16m8 0V39h13v25m8 0V30h13v34m8 0V20h13v44" />
      <circle class="card-motif__accent" cx="91" cy="20" r="5" />
      <path class="card-motif__line" d="M91 9v-5M91 32v-5M102 21h5M75 21h5M83 12l4 4M95 28l4 4" />
    <?php elseif($motif === 'framework'): ?>
      <path class="card-motif__line" d="M30 66V16m0 12h29m-29 12h43m-43 12h29m-29 12h43M59 28v-9m14 21v-9m-14 21v-9m14 21v-9" />
      <circle class="card-motif__accent" cx="59" cy="19" r="5" />
      <circle class="card-motif__accent" cx="73" cy="31" r="5" />
      <circle class="card-motif__accent" cx="59" cy="43" r="5" />
      <circle class="card-motif__accent" cx="73" cy="55" r="5" />
      <circle class="card-motif__accent" cx="73" cy="67" r="5" />
      <path class="card-motif__line" d="M73 67h28" />
    <?php elseif($motif === 'delivery'): ?>
      <path class="card-motif__line" d="M17 40h94M31 24v32m32-32v32m32-32v32" />
      <rect class="card-motif__accent" x="22" y="31" width="18" height="18" rx="4" />
      <rect class="card-motif__line" x="54" y="31" width="18" height="18" rx="4" />
      <rect class="card-motif__line" x="86" y="31" width="18" height="18" rx="4" />
      <path class="card-motif__line" d="M17 64h16m16 0h16m16 0h16" />
      <circle class="card-motif__accent" cx="41" cy="64" r="3" />
      <circle class="card-motif__accent" cx="73" cy="64" r="3" />
    <?php elseif($motif === 'hiring'): ?>
      <circle class="card-motif__line" cx="36" cy="29" r="9" />
      <circle class="card-motif__accent" cx="64" cy="22" r="11" />
      <circle class="card-motif__line" cx="92" cy="29" r="9" />
      <path class="card-motif__line" d="M19 64c1-12 7-19 17-19 6 0 10 3 13 8m40-8c10 0 16 7 17 19M43 66c1-15 8-23 21-23s20 8 21 23z" />
      <path class="card-motif__line" d="M64 54v8m-4-4h8" />
    <?php elseif($motif === 'fit'): ?>
      <path class="card-motif__line" d="M19 22h34c8 0 11 7 11 18s3 18 11 18h34M19 40h27m36 0h27" />
      <path class="card-motif__line" d="M55 26c5 3 9 8 9 14s-4 11-9 14" />
      <rect class="card-motif__accent" x="55" y="31" width="18" height="18" rx="5" />
      <path class="card-motif__line" d="M23 17v10m82 26v10" />
    <?php elseif($motif === 'facilitation'): ?>
      <circle class="card-motif__line" cx="64" cy="41" r="27" stroke-dasharray="2 5" />
      <path class="card-motif__line" d="M54 32h20a7 7 0 0 1 7 7v8a7 7 0 0 1-7 7h-4l-7 7v-7h-9a7 7 0 0 1-7-7v-8a7 7 0 0 1 7-7z" />
      <circle class="card-motif__accent" cx="24" cy="41" r="6" />
      <circle class="card-motif__accent" cx="104" cy="41" r="6" />
      <circle class="card-motif__line" cx="64" cy="8" r="5" />
      <circle class="card-motif__line" cx="64" cy="74" r="5" />
    <?php else: ?>
      <circle class="card-motif__line" cx="48" cy="40" r="24" />
      <circle class="card-motif__line" cx="80" cy="40" r="24" />
      <path class="card-motif__line" d="M64 16v-8m0 64v-8M24 40h-9m98 0h-9" />
      <circle class="card-motif__accent" cx="64" cy="40" r="8" />
      <circle class="card-motif__accent" cx="64" cy="8" r="3" />
      <circle class="card-motif__accent" cx="64" cy="72" r="3" />
    <?php endif ?>
  </svg>
</div>
