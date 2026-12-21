// Admin Appearance — Sections GraphQL operations. Sections belong to a theme and a
// channel; edits are staged as drafts and only reach the storefront on publish.

export const ADMIN_APPEARANCE_SECTIONS_LIST = `
  query adminAppearanceSections($code: String!, $channel: Int, $locale: String) {
    adminAppearanceSections(code: $code, channel: $channel, locale: $locale) {
      id
      _id
      name
      type
      themeCode
      channelId
      sortOrder
      status
      hasDraft
      isPinned
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_DELETE = `
  mutation deleteAdminAppearanceSection($id: ID!) {
    deleteAdminAppearanceSection(input: { id: $id }) {
      adminAppearanceSection {
        _id
        message
      }
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_DRAFT = `
  mutation saveDraftAdminAppearanceSection($sectionId: Int!, $options: Iterable!, $locale: String) {
    saveDraftAdminAppearanceSection(input: { sectionId: $sectionId, options: $options, locale: $locale }) {
      adminAppearanceSection {
        sectionId
        locale
        hasDraft
        message
      }
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_STATUS = `
  mutation updateStatusAdminAppearanceSection($sectionId: Int!, $status: Boolean!) {
    updateStatusAdminAppearanceSection(input: { sectionId: $sectionId, status: $status }) {
      adminAppearanceSection {
        sectionId
        draftStatus
        hasDraft
        message
      }
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_REORDER = `
  mutation reorderAdminAppearanceSection($sectionIds: Iterable!) {
    reorderAdminAppearanceSection(input: { sectionIds: $sectionIds }) {
      adminAppearanceSection {
        sectionIds
        message
      }
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_DUPLICATE = `
  mutation duplicateAdminAppearanceSection($sectionId: Int!) {
    duplicateAdminAppearanceSection(input: { sectionId: $sectionId }) {
      adminAppearanceSection {
        sectionId
        sourceId
        name
        type
        message
      }
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_DISCARD = `
  mutation discardSectionsAdminAppearanceTheme($code: String!, $channel: Int) {
    discardSectionsAdminAppearanceTheme(input: { code: $code, channel: $channel }) {
      adminAppearanceTheme {
        themeCode
        channelId
        sectionIds
        message
      }
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_FIELDS = `
  query adminAppearanceSectionFields($sectionId: Int!, $locale: String) {
    adminAppearanceSectionFields(sectionId: $sectionId, locale: $locale) {
      sectionId
      type
      locale
      schema
      options
    }
  }
`;

export const ADMIN_APPEARANCE_SECTION_PREVIEW = `
  query adminAppearanceSectionPreview($code: String!, $channel: Int, $locale: String) {
    adminAppearanceSectionPreview(code: $code, channel: $channel, locale: $locale) {
      themeCode
      channelId
      locale
      sections
    }
  }
`;
