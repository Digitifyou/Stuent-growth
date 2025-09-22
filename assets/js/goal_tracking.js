document.addEventListener('DOMContentLoaded', () => {
    const addGoalButton = document.querySelector('.add-goal');
    const goalNameInput = document.getElementById('goal-name');
    const goalTypeInput = document.getElementById('goal-type');
    const startDateInput = document.getElementById('start-date');
    const targetDateInput = document.getElementById('target-date');
    const milestonesInput = document.getElementById('milestones');
    const descriptionInput = document.getElementById('description');
    const goalList = document.getElementById('goal-list');

    const loadGoals = async () => {
        try {
            const response = await fetch('../public/goal_tracking.php');
            const result = await response.json();

            if (result.status === 'success') {
                const goals = result.data;
                goalList.innerHTML = ''; // Clear the list before rendering

                goals.forEach(goal => {
                    const goalItem = document.createElement('div');
                    goalItem.classList.add('goal-item');
                    goalItem.innerHTML = `
                        <h3>${goal.name}</h3>
                        <p><strong>Type:</strong> ${goal.type}</p>
                        <p><strong>Start Date:</strong> ${goal.start_date}</p>
                        <p><strong>Target Date:</strong> ${goal.target_date}</p>
                        <p><strong>Milestones:</strong> ${goal.milestones || 'None'}</p>
                        <p><strong>Description:</strong> ${goal.description || 'None'}</p>
                        <p><strong>status:</strong> ${goal.status || 'None'}</p>
                    `;
                    goalList.appendChild(goalItem);
                });
            } else {
                console.error(result.message);
            }
        } catch (error) {
            console.error('Error fetching goals:', error);
        }
    };

    addGoalButton.addEventListener('click', async () => {
        const goal = {
            name: goalNameInput.value,
            type: goalTypeInput.value,
            startDate: startDateInput.value,
            targetDate: targetDateInput.value,
            milestones: milestonesInput.value,
            description: descriptionInput.value,
        };

        try {
            const response = await fetch('../public/goal_tracking.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(goal),
            });

            const result = await response.json();
            if (result.status === 'success') {
                alert('Goal added successfully!');
                loadGoals(); // Reload goals
                goalNameInput.value = '';
                goalTypeInput.value = 'short-term';
                startDateInput.value = '';
                targetDateInput.value = '';
                milestonesInput.value = '';
                descriptionInput.value = '';
            } else {
                alert(result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while saving the goal.');
        }
    });

    // Load goals on page load
    loadGoals();
});
