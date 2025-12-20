import axios from 'axios';
import { getUrl } from '@/utils/formatter';

export const getContacts = async () => {
  try {
    const response = await axios.get(`${getUrl}/contacts`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getAddress = async () => {
  try {
    const response = await axios.get(`${getUrl}/address`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getContactCategories = async () => {
  try {
    const response = await axios.get(`${getUrl}/contacts/categories`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const sendContact = async (data) => {
  try {
    const response = await axios.post(`${getUrl}/contacts/send`, data);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
}
