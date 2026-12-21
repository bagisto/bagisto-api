// graphql/queries/productReviews.queries.ts

export const GET_PRODUCT_REVIEWS_BY_PRODUCT_ID = `
  query productReviewsByProduct($first: Int, $product_id: Int) {
    productReviews(first: $first, product_id: $product_id) {
      edges {
        cursor
        node {
          id
          _id
          name
          title
          rating
          comment
          status
          createdAt
          updatedAt
        }
      }
      totalCount
    }
  }
`;

export const GET_PRODUCT_REVIEWS_BY_STATUS = `
  query productReviewsByStatus($first: Int, $status: String) {
    productReviews(first: $first, status: $status) {
      edges {
        node {
          id
          _id
          title
          rating
          status
        }
      }
      totalCount
    }
  }
`;

export const GET_PRODUCT_REVIEWS_BY_RATING = `
  query productReviewsByRating($first: Int, $rating: Int) {
    productReviews(first: $first, rating: $rating) {
      edges {
        node {
          id
          _id
          title
          rating
          status
        }
      }
      totalCount
    }
  }
`;

// ============================================
// CREATE PRODUCT REVIEW MUTATIONS
// ============================================

// Create Product Review - Basic
export const CREATE_PRODUCT_REVIEW = `
  mutation createProductReview($input: createProductReviewInput!) {
    createProductReview(input: $input) {
      productReview {
        id
        _id
        name
        title
        rating
        comment
        status
        createdAt
        updatedAt
      }
    }
  }
`;

// ============================================
// UPDATE PRODUCT REVIEW MUTATIONS
// ============================================

// Update Product Review - Basic
export const UPDATE_PRODUCT_REVIEW = `
  mutation updateProductReview($input: updateProductReviewInput!) {
    updateProductReview(input: $input) {
      productReview {
        id
        _id
        name
        title
        rating
        comment
        status
      }
    }
  }
`;

// ============================================
// DELETE PRODUCT REVIEW MUTATIONS
// ============================================

