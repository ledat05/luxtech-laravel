<!-- Dropdown Danh mục -->
<div x-data="{ open: false }" class="relative">
  <button @click="open = !open"
          class="bg-yellow-500 text-black px-4 py-2 rounded flex items-center space-x-2 hover:bg-yellow-600">
      <i class="bi bi-list"></i>
      <span>Danh mục</span>
      <i class="bi bi-chevron-down"></i>
  </button>

  <!-- Danh mục xổ xuống -->
  <div x-show="open" @click.away="open = false"
       x-transition
       class="absolute left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border z-50">
      <ul class="divide-y divide-gray-200">
          @foreach(\App\Models\Category::all() as $cat)
              <li>
                  <a href="{{ route('categories.products', $cat->id) }}" 
                     class="flex items-center px-4 py-3 hover:bg-gray-100 transition">
                      <!-- Icon -->
                      @if($cat->icon)
                          <i class="fa {{ $cat->icon }} text-lg mr-3"></i>
                      @else
                          <i class="bi bi-folder text-lg mr-3"></i>
                      @endif
                      <!-- Tên -->
                      <span>{{ $cat->name }}</span>
                      <i class="bi bi-chevron-right ml-auto text-gray-400"></i>
                  </a>
              </li>
          @endforeach
      </ul>
  </div>
</div>
