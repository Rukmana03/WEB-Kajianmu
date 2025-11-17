<header class="relative w-full bg-cream-light border-b border-b-[#0000001A]" x-data="{ mobileOpen: false }">
  
  <nav class="container flex flex-wrap items-center !md:items-stretch justify-between">
    
    
    <a 
      href="<?php echo e(home_url('/')); ?>" 
      class="font-inter font-bold text-lg text-gray-900 leading-110 tracking-tight uppercase py-3 px-6 
             border-l border-r border-l-[#0000001A] border-r-[#0000001A]"
    >
      <?php echo $siteName; ?>

    </a>

    
    <button
      @click="mobileOpen = !mobileOpen"
      :aria-expanded="mobileOpen"
      type="button"
      class="inline-flex items-center justify-center p-2 w-10 h-10 text-sm text-gray-700 rounded-lg md:hidden hover:bg-cream-dark focus:outline-none focus:ring-2 focus:ring-cream-dark"
      aria-controls="navbar-menu"
    >
      <span class="sr-only">Buka menu utama</span>
      <svg class="w-5 h-5" aria-hidden="true" fill="none" viewBox="0 0 17 14" :class="{'hidden': mobileOpen}">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
      </svg>
      <svg class="w-5 h-5" aria-hidden="true" fill="none" viewBox="0 0 14 14" :class="{'hidden': !mobileOpen}" style="display: none;">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l6 6m0 0l6 6M7 7l6-6M7 7l-6 6"/>
      </svg>
    </button>

    <div :class="mobileOpen ? 'block' : 'hidden'" class="w-full md:block md:w-auto mt-4 md:mt-0" id="navbar-menu">
      <ul class="flex flex-col font-normal text-base leading-140 tracking-custom md:flex md:flex-row h-full">
        
        <?php if(!empty($primaryNavigation)): ?>
          <?php $__currentLoopData = $primaryNavigation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $isActive = $item['isActive'];
            ?>

            <?php if(!empty($item['children'])): ?>
              <li class="relative md:border-r md:border-r-[#0000001A] <?php echo e($loop->first ? 'md:border-l md:border-l-[#0000001a]' : ''); ?>" x-data="{ dropdownOpen: false }">
                <button
                  @click.prevent="dropdownOpen = !dropdownOpen"
                  @mouseenter.window="if(window.innerWidth >= 768) dropdownOpen = true"
                  @mouseleave.window="if(window.innerWidth >= 768) dropdownOpen = false"
                  class="group flex items-center justify-between w-full md:w-[127px] h-full
                         py-3 px-[14px]
                         hover:bg-brand-orange hover:text-white
                         <?php echo e($isActive ? 'bg-brand-orange text-white' : 'text-gray-700'); ?>

                         "
                >
                <span class="flex items-center">
                  <?php echo $item['title']; ?>

                  </span>
                  <span class="flex items-center">
                    <?php if($isActive): ?>
                      <div class="size-6px bg-black mr-2"></div>
                    <?php else: ?>
                      <div class="size-6px bg-brand-orange mr-2 group-hover:bg-black"></div>
                    <?php endif; ?>
                   <svg class="w-2.5 h-2.5 ms-2" aria-hidden="true" fill="none" viewBox="0 0 10 6">
                     <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                   </svg>
                  </span>
                </button>
                
                
                <div x-show="dropdownOpen" x-transition @click.away="dropdownOpen = false" class="z-20 absolute left-0 mt-5 font-normal bg-white rounded-lg shadow w-44" style="display: none;">
                  <ul class="py-2 font-inter text-gray-700">
                    <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <li>
                        <a 
                          href="<?php echo e($child['url']); ?>" 
                          class="block font-inter  hover:bg-cream-light <?php echo e($child['isActive'] ? 'text-brand-orange font-semibold' : ''); ?>"
                          target="<?php echo e($child['target']); ?>"
                        >
                          <?php echo $child['title']; ?>

                        </a>
                      </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
                </div>
              </li>
            
            
            <?php else: ?>
              <li class="md:border-r md:border-r-[#0000001A] <?php echo e($loop->first ? 'md:border-l md:border-l-[#0000001A]' : ''); ?>">
                <a 
                  href="<?php echo e($item['url']); ?>" 
                  target="<?php echo e($item['target']); ?>"
                  class="group flex items-center justify-between w-full md:w-[127px] h-full
                         py-3 px-[14px]
                         hover:bg-brand-orange hover:text-white
                         <?php echo e($isActive ? 'bg-brand-orange text-white' : 'text-gray-700'); ?>

                         "
                >
                 <?php echo $item['title']; ?>

                   <?php if($isActive): ?>
                     <div class="size-6px bg-black"></div>
                   <?php else: ?>
                     <div class="size-6px bg-brand-orange group-hover:bg-black"></div>
                   <?php endif; ?>
                </a>
              </li>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
      </ul>
    </div>
  </nav>
</header><?php /**PATH /var/www/html/wp-content/themes/riset-wordpress-sage/resources/views/sections/header.blade.php ENDPATH**/ ?>