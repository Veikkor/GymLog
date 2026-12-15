function updateClock() {
    const now = new Date();

    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');

    document.getElementById('clock').textContent =
        `${hours}:${minutes}:${seconds}`;
}

updateClock();

setInterval(updateClock, 1000);





const addExerciseButton = document.querySelector('.new-workout-button');
const exerciseSelect = document.getElementById('liike_id');
const selectedExercises = document.getElementById('selected-exercises');
    let exerciseIndex = 0;
addExerciseButton.addEventListener('click', function() {

    const selectedOption = exerciseSelect.options[exerciseSelect.selectedIndex];

    const exerciseId = exerciseSelect.value;
    const exerciseName = selectedOption.textContent;
    const currentExerciseIndex = exerciseIndex;

    if (exerciseId === '') {
        alert('Please select an exercise!');
        return;
    }

    const exerciseCard = document.createElement('div');
    exerciseCard.classList.add('exercise-item');
        const exerciseIdInput = document.createElement('input');
        exerciseIdInput.type = 'hidden';
        exerciseIdInput.name = `liikkeet[${exerciseIndex}][liike_id]`;
        exerciseIdInput.value = exerciseId;
        exerciseCard.appendChild(exerciseIdInput);

    const exerciseTitle = document.createElement('h3');
    exerciseTitle.textContent = exerciseName;

    exerciseCard.appendChild(exerciseTitle);

            // Remove-painike
            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.textContent = 'Remove';
            removeButton.classList.add('remove-exercise-button');

            removeButton.addEventListener('click', function() {
                exerciseCard.remove();
            });

            // Sarjojen säiliö
            const setsContainer = document.createElement('div');
            setsContainer.classList.add('sets-container');

            // Sarjojen otsikot
            const setRow = document.createElement('div');
            setRow.classList.add('set-row');

            setRow.innerHTML = `
                <span>Set</span>
                <span>Weight (kg)</span>
                <span>Reps</span>
            `;

            setsContainer.appendChild(setRow);

            // Ensimmäinen sarja
            let setNumber = 1;

            const firstSet = document.createElement('div');
            firstSet.classList.add('set-row');
            
            firstSet.innerHTML = `
                <span>1</span>
                <input type="number"
                    name="liikkeet[${exerciseIndex}][sarjat][1][paino_kg]"
                    placeholder="0" min="0" step="0.5" required>

                <input type="number"
                    name="liikkeet[${exerciseIndex}][sarjat][1][toistot]"
                    placeholder="0" min="1" required>
            `;

            setsContainer.appendChild(firstSet);

            // Add Set -painike
            const addSetButton = document.createElement('button');
            addSetButton.type = 'button';
            addSetButton.textContent = '+ Add Set';
            addSetButton.classList.add('add-set-button');

            // Uuden sarjan lisääminen
            addSetButton.addEventListener('click', function() {
                setNumber++;

                const newSet = document.createElement('div');
                newSet.classList.add('set-row');

                newSet.innerHTML = `
                    <span>${setNumber}</span>
                    <input type="number"
                        name="liikkeet[${currentExerciseIndex}][sarjat][${setNumber}][paino_kg]"
                        placeholder="0" min="0" step="0.5" required>

                    <input type="number"
                        name="liikkeet[${currentExerciseIndex}][sarjat][${setNumber}][toistot]"
                        placeholder="0" min="1" required>
                `;

                setsContainer.appendChild(newSet);
            });

            // Painikkeiden yhteinen säiliö
            const exerciseButtons = document.createElement('div');
            exerciseButtons.classList.add('exercise-buttons');

            exerciseButtons.appendChild(addSetButton);
            exerciseButtons.appendChild(removeButton);

            // Lisätään kaikki liikekorttiin oikeassa järjestyksessä
            exerciseCard.appendChild(setsContainer);
            exerciseCard.appendChild(exerciseButtons);

    selectedExercises.appendChild(exerciseCard);
        exerciseIndex++;
});

function toggleWorkout(card) {
    card.classList.toggle('open');
}