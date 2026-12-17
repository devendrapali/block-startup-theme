/* document.addEventListener('DOMContentLoaded', function() {
    
    const cycleSelects = document.querySelectorAll('.click-cycle-select');
  
    cycleSelects.forEach(wrapper => {
      
        const displayBox  = wrapper.querySelector('.current-selection');
        const displayText = wrapper.querySelector('.text');
        const hiddenInput = wrapper.querySelector('input[type="hidden"]');
        
   
        const rawData = wrapper.getAttribute('data-options');
        let categories = [];
        try {
         
            categories = JSON.parse(rawData);
        } catch (e) {
            console.error('Error parsing categories', e);
            categories = [{slug: '', name: 'All Categories'}]; // Fallback
        }
  
        let currentIndex = 0;
  
    
        wrapper.style.position = 'relative';
        wrapper.style.display = 'flex';
        wrapper.style.alignItems = 'center';
        

        displayBox.addEventListener('click', function(e) {
            e.preventDefault();
            

            currentIndex++;
  

            if (currentIndex >= categories.length) {
                currentIndex = 0;
            }
  
       
            const nextOption = categories[currentIndex];
  
            displayText.textContent = nextOption.name;
            
         
            hiddenInput.value = nextOption.slug;
  
    
            displayText.style.opacity = '0.5';
            setTimeout(() => displayText.style.opacity = '1', 150);
        });
    });
  
  });
 */