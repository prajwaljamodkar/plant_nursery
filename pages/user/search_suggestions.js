/**
 * Flora Heaven - Search Suggestions Autocomplete Controller
 * 
 * Provides real-time dynamic search suggestions with product thumbnails,
 * category, and price details. Supports keyboard navigation (Arrow Up/Down, Enter, Esc)
 * and debounces network requests to minimize database load.
 */

document.addEventListener('DOMContentLoaded', () => {
    const searchInputs = document.querySelectorAll('input[name="query"]');
    
    searchInputs.forEach(input => {
        const parent = input.closest('.relative');
        if (!parent) return;
        
        // Disable default browser autocomplete to prevent layout clashing
        input.setAttribute('autocomplete', 'off');
        
        // Create premium glassmorphic dropdown container
        const dropdown = document.createElement('div');
        dropdown.className = 'absolute left-0 right-0 mt-2 bg-white border border-secondary/20 rounded-2xl shadow-xl z-50 overflow-hidden hidden max-h-96 overflow-y-auto';
        parent.appendChild(dropdown);
        
        let activeIndex = -1;
        let suggestions = [];
        
        // Fetch matching suggestions from the backend API
        const fetchSuggestions = async (query) => {
            if (query.length < 2) {
                dropdown.innerHTML = '';
                dropdown.classList.add('hidden');
                activeIndex = -1;
                suggestions = [];
                return;
            }
            
            try {
                const response = await fetch(`search_suggestions.php?query=${encodeURIComponent(query)}`);
                if (!response.ok) throw new Error('Network response error');
                suggestions = await response.json();
                
                if (suggestions.error) {
                    console.error('Suggestions error:', suggestions.error);
                    return;
                }
                
                renderSuggestions(suggestions);
            } catch (err) {
                console.error('Error fetching suggestions:', err);
            }
        };
        
        // Render search results inside the dropdown
        const renderSuggestions = (list) => {
            dropdown.innerHTML = '';
            activeIndex = -1;
            
            if (list.length === 0) {
                dropdown.innerHTML = `<div class="p-4 text-center text-charcoal/50 text-sm">No plants found</div>`;
                dropdown.classList.remove('hidden');
                return;
            }
            
            const ul = document.createElement('ul');
            ul.className = 'divide-y divide-secondary/10 m-0 p-0 list-none';
            
            list.forEach((item, index) => {
                const li = document.createElement('li');
                li.className = 'flex items-center gap-3 p-3 hover:bg-primary/5 transition-colors cursor-pointer';
                li.dataset.index = index;
                
                const formattedPrice = parseFloat(item.price).toFixed(2);
                
                li.innerHTML = `
                    <img src="${item.image}" alt="${item.name}" class="w-10 h-10 object-cover rounded-lg border border-secondary/10" onerror="this.src='../../assets/images/default-plant.jpg'"/>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-sm text-charcoal truncate">${item.name}</div>
                        <div class="text-[10px] uppercase font-bold tracking-wider text-charcoal/40">${item.category || 'Plant'}</div>
                    </div>
                    <div class="font-bold text-primary text-sm">₹${formattedPrice}</div>
                `;
                
                // Navigate on click
                li.addEventListener('click', () => {
                    window.location.href = `product_details.php?id=${item.id}`;
                });
                
                ul.appendChild(li);
            });
            
            dropdown.appendChild(ul);
            dropdown.classList.remove('hidden');
        };
        
        // Highlight active items during keyboard navigation
        const updateHighlight = () => {
            const items = dropdown.querySelectorAll('li');
            items.forEach((item, idx) => {
                if (idx === activeIndex) {
                    item.classList.add('bg-primary/10');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('bg-primary/10');
                }
            });
        };
        
        // 250ms Debounced Input Listener
        let debounceTimeout;
        input.addEventListener('input', (e) => {
            clearTimeout(debounceTimeout);
            const query = e.target.value.trim();
            debounceTimeout = setTimeout(() => {
                fetchSuggestions(query);
            }, 250);
        });
        
        // Refetch/show when focusing back
        input.addEventListener('focus', () => {
            const query = input.value.trim();
            if (query.length >= 2) {
                fetchSuggestions(query);
            }
        });
        
        // Keyboard Navigation Support
        input.addEventListener('keydown', (e) => {
            if (dropdown.classList.contains('hidden')) return;
            
            const items = dropdown.querySelectorAll('li');
            if (items.length === 0) return;
            
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % items.length;
                updateHighlight();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + items.length) % items.length;
                updateHighlight();
            } else if (e.key === 'Enter') {
                if (activeIndex >= 0 && activeIndex < items.length) {
                    e.preventDefault();
                    const selectedItem = suggestions[activeIndex];
                    window.location.href = `product_details.php?id=${selectedItem.id}`;
                }
            } else if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
                activeIndex = -1;
            }
        });
        
        // Dismiss suggestion box when clicking outside the component
        document.addEventListener('click', (e) => {
            if (!parent.contains(e.target)) {
                dropdown.classList.add('hidden');
                activeIndex = -1;
            }
        });
    });
});
