document.addEventListener("DOMContentLoaded", function() {
    
    const troopsGallery = document.querySelectorAll(".troop");
    
    troopsGallery.forEach(troop => {
        troop.addEventListener("click", function() {
            
            troopsGallery.forEach(t => t.classList.remove("selected"));
            
            this.classList.add("selected");
            
            const name = this.dataset.name;
            const strength = this.dataset.strength;
            
            alert(`${name.toUpperCase()} memiliki kekuatan ${strength}!`);
        });
    });
    
    const battleForm = document.getElementById("battle-form");
    const arenaSection = document.getElementById("arena-section");
    
    const troopData = {};
    troopsGallery.forEach(troop => {
        troopData[troop.dataset.name] = {
            strength: parseInt(troop.dataset.strength),
            cry: troop.dataset.cry,
            img: troop.dataset.img
        };
    });

    battleForm.addEventListener("submit", function(event) {
        event.preventDefault();
        
        const attackerName = document.getElementById("penyerang-select").value;
        const enemyName = document.getElementById("musuh-select").value;

        if (!attackerName || !enemyName) {
            alert("Harap pilih Penyerang dan Musuh!");
            return;
        }

        if (attackerName === enemyName) {
            alert("Pasukan tidak bisa bertarung melawan dirinya sendiri!");
            return;
        }

        const attacker = troopData[attackerName];
        const enemy = troopData[enemyName];
        
        document.getElementById("arena-attacker-img").src = attacker.img;
        document.getElementById("arena-enemy-img").src = enemy.img;
        
        document.getElementById("battle-narration").textContent = attacker.cry;

        document.getElementById("vs-text").textContent = attackerName + " VS " + enemyName;
        
        arenaSection.style.display = "flex";
        
        let resultMessage = "";
        
        if (attacker.strength > enemy.strength) {
            resultMessage = `${attackerName.toUpperCase()} menang dalam pertempuran!`; 
        } else if (attacker.strength < enemy.strength) {
            resultMessage = `${enemyName.toUpperCase()} menang dalam pertempuran!`;
        } else {
            resultMessage = "Pertarungan sangat sengit!"; 
        }
        
        setTimeout(function() {
            alert(resultMessage);
        }, 1000); // 1000ms = 1 detik
    });
});