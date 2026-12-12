# E2E tests (wp-env + Playwright)

## Local

```bash
composer install
npm install
npx wp-env start
npm run test:e2e:install
npm run test:e2e
npx wp-env stop
```

Default site URL: `http://localhost:8888` (admin / password).