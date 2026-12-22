import { defineConfig } from 'vitepress'

const base = process.env.DOCS_BASE ?? '/'
const github = 'https://github.com/hosni/scramble-model-examples'

export default defineConfig({
  base,
  title: 'Scramble Model Examples',
  description:
    'Generate OpenAPI examples in Scramble from Laravel model factories and custom example providers.',
  lang: 'en-US',
  lastUpdated: true,
  cleanUrls: true,
  ignoreDeadLinks: false,
  head: [
    ['meta', { name: 'theme-color', content: '#0f766e' }],
    ['meta', { name: 'author', content: 'Hossein Hosni' }],
  ],
  themeConfig: {
    siteTitle: 'Scramble Model Examples',
    nav: [
      { text: 'Guide', link: '/quick-start' },
      { text: 'API', link: '/configuration' },
      { text: 'Changelog', link: '/changelog' },
      { text: 'GitHub', link: github },
    ],
    sidebar: [
      {
        text: 'Guide',
        items: [
          { text: 'Introduction', link: '/' },
          { text: 'Installation', link: '/installation' },
          { text: 'Quick start', link: '/quick-start' },
          { text: 'Factories', link: '/factories' },
          { text: 'Custom providers', link: '/providers' },
          { text: 'Attributes', link: '/attributes' },
          { text: 'Model resolution', link: '/model-resolution' },
          { text: 'Verification', link: '/verification' },
        ],
      },
      {
        text: 'Reference',
        items: [
          { text: 'Configuration', link: '/configuration' },
          { text: 'Limitations', link: '/limitations' },
          { text: 'Development', link: '/development' },
          { text: 'Changelog', link: '/changelog' },
        ],
      },
    ],
    socialLinks: [{ icon: 'github', link: github }],
    search: { provider: 'local' },
    editLink: {
      pattern: `${github}/edit/master/docs/:path`,
      text: 'Edit this page on GitHub',
    },
    footer: {
      message: 'Released under the MIT License.',
      copyright: 'Copyright © 2026 Hossein Hosni',
    },
  },
})
