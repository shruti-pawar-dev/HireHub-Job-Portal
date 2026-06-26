const categorySelect = document.getElementById("category_id");
const skillsSelect = document.getElementById("skills");

categorySelect.addEventListener("change", function() {
    const categoryId = this.value;
    skillsSelect.innerHTML = '<option value="">Loading skills...</option>';

    if (categoryId) {
        fetch('fetch_skills.php?category_id=' + categoryId)
            .then(response => response.json())
            .then(data => {
                skillsSelect.innerHTML = '';
                if (data.error) {
                    skillsSelect.innerHTML = '<option value="">Error loading skills</option>';
                    console.error('Error fetching skills:', data.error);
                } else if (data.length > 0) {
                    data.forEach(skill => {
                        const option = document.createElement("option");
                        option.value = skill.skill_id; // Use the skill_id from the database
                        option.textContent = skill.skill_name;
                        skillsSelect.appendChild(option);
                    });
                } else {
                    skillsSelect.innerHTML = '<option value="">No skills found for this category</option>';
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                skillsSelect.innerHTML = '<option value="">Failed to load skills</option>';
            });
    } else {
        skillsSelect.innerHTML = '<option value="">Select a job category first</option>';
    }
});