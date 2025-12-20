// Add electives display after cluster selection
const electivesHtml = `
<!-- Electives Display -->
<div x-show="filteredElectives.length > 0" class="mt-4 p-3 bg-blue-50 rounded-lg">
  <h4 class="text-sm font-semibold text-blue-800 mb-2">Available Electives:</h4>
  <div class="grid grid-cols-1 gap-1">
    <template x-for="elective in filteredElectives" :key="elective.id">
      <div class="text-xs text-blue-700 bg-white px-2 py-1 rounded border">
        <span x-text="elective.name"></span>
        <span class="text-gray-500" x-text="'(G' + elective.grade_level + ', S' + elective.semester + ')'"></span>
      </div>
    </template>
  </div>
</div>
`;

// Add x-model="selectedCluster" to cluster select elements