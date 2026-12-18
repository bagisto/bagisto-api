import { test, expect } from '@playwright/test';
import {
  GET_DEFAULT_CHANNEL,
  GET_DEFAULT_CHANNEL_MINIMAL,
} from '../../graphql/Queries/defaultChannel.queries';
import { sendGraphQLRequest } from '../../graphql/helpers/graphqlClient';

const DEFAULT_CHANNEL_CODE = 'default';

test.describe('default channel graphql api tests', () => {
  test('should return the default channel', async ({ request }) => {
    const response = await sendGraphQLRequest(request, GET_DEFAULT_CHANNEL);
    expect(response.status()).toBe(200);

    const body = await response.json();
    expect(body.errors).toBeUndefined();

    expect(body.data.defaultChannel.code).toBe(DEFAULT_CHANNEL_CODE);
  });

  test('should return the default channel with its configuration', async ({ request }) => {
    const response = await sendGraphQLRequest(request, GET_DEFAULT_CHANNEL);
    expect(response.status()).toBe(200);

    const body = await response.json();
    expect(body.errors).toBeUndefined();

    const node = body.data.defaultChannel;
    expect(node.code).toBe(DEFAULT_CHANNEL_CODE);
    expect(typeof node._id).toBe('number');
    expect(typeof node.name).toBe('string');
    expect(node.name.length).toBeGreaterThan(0);
    expect(typeof node.rootCategoryId).toBe('number');
    expect(typeof node.defaultLocaleId).toBe('number');
    expect(typeof node.baseCurrencyId).toBe('number');
    expect(typeof node.isMaintenanceOn).toBe('boolean');
  });

  test('should expose the minimal default channel shape', async ({ request }) => {
    const response = await sendGraphQLRequest(request, GET_DEFAULT_CHANNEL_MINIMAL);
    expect(response.status()).toBe(200);

    const body = await response.json();
    expect(body.errors).toBeUndefined();

    const channel = body.data.defaultChannel;
    expect(channel.code).toBe(DEFAULT_CHANNEL_CODE);
    expect(Object.keys(channel).sort()).toEqual(['code', 'id', 'name']);
  });

  test('should identify the default channel by its iri', async ({ request }) => {
    const response = await sendGraphQLRequest(request, GET_DEFAULT_CHANNEL);
    expect(response.status()).toBe(200);

    const body = await response.json();
    expect(body.errors).toBeUndefined();
    expect(body.data.defaultChannel.id).toBe(`/api/shop/default-channels/${body.data.defaultChannel._id}`);
  });
});
