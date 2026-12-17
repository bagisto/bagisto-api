export const ADMIN_CMS_PAGE_DETAIL = `
  query adminCmsPage($id: ID!) {
    adminCmsPage(id: $id) { id _id urlKey pageTitle htmlContent }
  }
`;

export const ADMIN_CMS_PAGE_CREATE = `
  mutation createAdminCmsPage(
    $urlKey: String!, $pageTitle: String!, $htmlContent: String!, $channels: Iterable!
  ) {
    createAdminCmsPage(input: {
      urlKey: $urlKey, pageTitle: $pageTitle, htmlContent: $htmlContent, channels: $channels
    }) {
      adminCmsPage { id _id urlKey pageTitle }
    }
  }
`;

export const ADMIN_CMS_PAGE_UPDATE = `
  mutation updateAdminCmsPage($id: ID!, $en: Iterable, $channels: Iterable, $locale: String) {
    updateAdminCmsPage(input: { id: $id, en: $en, channels: $channels, locale: $locale }) {
      adminCmsPage { id _id }
    }
  }
`;

