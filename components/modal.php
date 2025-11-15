<div id="sightingModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Sighting Details</h3>
            <button class="modal-close" onclick="closeModal('sightingModal')">
                <i data-feather="x"></i>
            </button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Dynamic content -->
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('sightingModal')">Close</button>
        </div>
    </div>
</div>

<div id="imageModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Image Preview</h3>
            <button class="modal-close" onclick="closeModal('imageModal')">
                <i data-feather="x"></i>
            </button>
        </div>
        <div class="modal-body">
            <img id="modalImage" src="" alt="Preview" style="width: 100%; border-radius: 8px;">
        </div>
    </div>
</div>

<script>
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

function viewSightingDetails(sightingId) {
    fetch('get_sighting.php?id=' + sightingId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const sighting = data.sighting;
                document.getElementById('modalTitle').textContent = sighting.species + ' Sighting';
                document.getElementById('modalBody').innerHTML = `
                    <div class="sighting-details">
                        <div class="detail-row">
                            <strong>Location:</strong> ${sighting.location}
                        </div>
                        <div class="detail-row">
                            <strong>Date & Time:</strong> ${new Date(sighting.created_at).toLocaleString()}
                        </div>
                        <div class="detail-row">
                            <strong>Observer:</strong> ${sighting.observer_name || 'Anonymous'}
                        </div>
                        <div class="detail-row">
                            <strong>Status:</strong> <span class="badge badge-${sighting.status === 'verified' ? 'success' : 'warning'}">${sighting.status}</span>
                        </div>
                        <div class="detail-section">
                            <strong>Observation Details:</strong>
                            <p>${sighting.animal_details}</p>
                        </div>
                        ${sighting.images && sighting.images.length > 0 ? `
                        <div class="detail-section">
                            <strong>Images:</strong>
                            <div class="image-gallery">
                                ${JSON.parse(sighting.images).map(img => `
                                    <img src="${img}" alt="Sighting image" onclick="viewImage('${img}')" style="cursor: pointer;">
                                `).join('')}
                            </div>
                        </div>
                        ` : ''}
                    </div>
                `;
                openModal('sightingModal');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading sighting details');
        });
}

function viewImage(src) {
    document.getElementById('modalImage').src = src;
    openModal('imageModal');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modals = document.getElementsByClassName('modal');
    for (let modal of modals) {
        if (event.target === modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    feather.replace();
});
</script>