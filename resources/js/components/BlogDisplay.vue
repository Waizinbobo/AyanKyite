<template>
  <section class="blog-section py-5">
    <div class="container">
      <!-- Blog Header -->
      <div class="text-center mb-5">
        <h3 class="display-4 fs-2 fw-bold text-warning mb-3">
          <i class="bi bi-journal-text me-3"></i>
          Our Blog
        </h3>
        <p class="lead text-muted">
          Discover our latest stories, culinary insights, and restaurant updates
        </p>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-warning" role="status" style="width: 3rem; height: 3rem;">
          <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-3">Loading blog posts...</p>
      </div>

      <!-- Blog Posts Grid -->
      <div v-else-if="blogs.length > 0" class="row g-4">
        <div v-for="blog in blogs" :key="blog.id" class="col-lg-4 col-md-6">
          <div class="card h-100 shadow-sm blog-card">
            <!-- Blog Image -->
            <div class="blog-image-container">
              <img
                v-if="blog.image"
                :src="getImageUrl(blog.image)"
                :alt="blog.title"
                class="card-img-top blog-image"
              >
              <div v-else class="card-img-top blog-image-placeholder d-flex align-items-center justify-content-center">
                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
              </div>
            </div>

            <!-- Blog Content -->
            <div class="card-body d-flex flex-column">
              <div class="mb-3">
                <span class="badge bg-warning text-dark me-2">
                  <i class="bi bi-calendar3 me-1"></i>
                  {{ formatDate(blog.published_at) }}
                </span>
                <span class="badge bg-secondary">
                  <i class="bi bi-person me-1"></i>
                  {{ blog.author || 'Admin' }}
                </span>
              </div>

              <h5 class="card-title fw-bold mb-3">{{ blog.title }}</h5>

              <p v-if="blog.excerpt" class="card-text text-muted flex-grow-1">
                {{ blog.excerpt }}
              </p>
              <p v-else class="card-text text-muted flex-grow-1">
                {{ truncateContent(blog.content, 150) }}
              </p>

              <div class="mt-auto">
                <button @click="viewBlog(blog)" class="btn btn-outline-warning">
                  <i class="bi bi-arrow-right me-2"></i>
                  Read More
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- No Blogs State -->
      <div v-else class="text-center py-5">
        <div class="empty-state">
          <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
          <h3 class="mt-3 text-muted">No Blog Posts Yet</h3>
          <p class="text-muted">Check back soon for our latest updates and stories!</p>
        </div>
      </div>
    </div>

    <!-- Blog Detail Modal -->
    <div class="modal fade" :class="{ show: showBlogModal }" :style="{ display: showBlogModal ? 'block' : 'none' }" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ selectedBlog?.title }}</h5>
            <button @click="closeBlogModal" type="button" class="btn-close"></button>
          </div>
          <div class="modal-body">
            <div v-if="selectedBlog">
              <!-- Blog Image -->
              <div class="text-center mb-4">
                <img
                  v-if="selectedBlog.image"
                  :src="getImageUrl(selectedBlog.image)"
                  :alt="selectedBlog.title"
                  class="img-fluid rounded"
                  style="max-height: 300px; object-fit: cover;"
                >
              </div>

              <!-- Blog Meta -->
              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <span class="badge bg-warning text-dark me-2">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ formatDate(selectedBlog.published_at) }}
                  </span>
                  <span class="badge bg-secondary">
                    <i class="bi bi-person me-1"></i>
                    {{ selectedBlog.author || 'Admin' }}
                  </span>
                </div>
              </div>

              <!-- Blog Content -->
              <div class="blog-content">
                <div v-html="formatContent(selectedBlog.content)"></div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button @click="closeBlogModal" type="button" class="btn btn-secondary">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Backdrop -->
    <div v-if="showBlogModal" class="modal-backdrop fade show"></div>
  </section>
</template>

<script>
export default {
  name: 'BlogDisplay',
  data() {
    return {
      loading: false,
      blogs: [],
      showBlogModal: false,
      selectedBlog: null
    }
  },
  mounted() {
    this.fetchBlogs();
  },
  methods: {
    async fetchBlogs() {
      this.loading = true;
      try {
        const response = await fetch('/api/blogs');
        const result = await response.json();

        if (result.success) {
          this.blogs = result.data;
        } else {
          console.error('Error fetching blogs:', result.message);
        }
      } catch (error) {
        console.error('Error:', error);
      } finally {
        this.loading = false;
      }
    },

    getImageUrl(imagePath) {
      if (!imagePath) return '';
      if (imagePath.startsWith('data:')) return imagePath;
      if (imagePath.startsWith('http')) return imagePath;
      // Handle Laravel storage paths
      if (imagePath.startsWith('blogs/')) {
        return '/storage/' + imagePath;
      }
      return '/' + imagePath;
    },

    formatDate(dateString) {
      if (!dateString) return 'Not published';
      return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      });
    },

    truncateContent(content, maxLength) {
      if (!content) return '';
      if (content.length <= maxLength) return content;
      return content.substring(0, maxLength) + '...';
    },

    formatContent(content) {
      if (!content) return '';
      // Convert line breaks to HTML
      return content.replace(/\n/g, '<br>');
    },

    viewBlog(blog) {
      this.selectedBlog = blog;
      this.showBlogModal = true;
    },

    closeBlogModal() {
      this.showBlogModal = false;
      this.selectedBlog = null;
    }
  }
}
</script>

<style scoped>
.blog-section {
  background-color: #f8f9fa;
  min-height: 60vh;
}

.blog-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border: none;
  border-radius: 15px;
  overflow: hidden;
}

.blog-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

.blog-image-container {
  height: 200px;
  overflow: hidden;
}

.blog-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.blog-card:hover .blog-image {
  transform: scale(1.05);
}

.blog-image-placeholder {
  background-color: #f8f9fa;
  height: 200px;
}

.blog-content {
  line-height: 1.8;
  font-size: 1.1rem;
}

.empty-state {
  padding: 3rem 0;
}

.modal-backdrop {
  z-index: 1040;
}

.modal {
  z-index: 1050;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .blog-section {
    padding: 2rem 0;
  }

  .blog-card {
    margin-bottom: 1rem;
  }
}
</style>
