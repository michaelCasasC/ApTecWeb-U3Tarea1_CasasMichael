   <?php require __DIR__ . '/partials/header.php'; ?>
   <div class="border-b border-gray-200 pb-8 mb-8">
      <h2 class="text-4xl font-semibold text-gray-900 sm:text-5xl">Mis proyectos recientes</h2>

      <p class="text-lg text-gray-600 w-full max-w-4xl">
         Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque suscipit qui necessitatibus officiis soluta voluptatum numquam a aperiam quasi nemo quas ullam eaque, optio modi nam ut odit dolore. Impedit.
      </p>
   </div>

   <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-8 gap-y-16">

   <!--mostrar los datos tomados del arreglo bidimensional-->

  <?php foreach ($enlacesCategorizados as $categoria => $enlaces): ?>

   <!-- CARD DE CATEGORÍA -->
   <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition p-8 border border-gray-100">

      <!-- TÍTULO -->
      <h3 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3">
         <?= $categoria ?>
      </h3>

      <!-- LISTA -->
      <ul class="space-y-5">

         <?php foreach ($enlaces as $enlace): ?>
            <li class="group">

               <a 
                  href="<?= $enlace['url'] ?>" 
                  target="_blank"
                  class="text-lg font-semibold text-blue-600 group-hover:text-blue-800 transition"
               >
                  Visitar sitio →
               </a>

               <p class="text-gray-600 text-sm mt-1">
                  <?= $enlace['descripcion'] ?>
               </p>

            </li>
         <?php endforeach; ?>

      </ul>

   </div>

<?php endforeach; ?>


   </div>
   <div class="my-16">
    <a href="/links/create" class="text-sm font-semibold text-gray-900">
        Registrar &rarr;
    </a>
   </div>
   <?php require __DIR__ . '/partials/footer.php'; ?>