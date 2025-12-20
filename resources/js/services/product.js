import axios from 'axios';
import { getUrl } from '@/utils/formatter';
import { useProductStore } from '@/stores/product';

export const getSolutions = async () => {
  const productStore = useProductStore();
  try {
    const response = await axios.get(`${getUrl}/product/solutions`);
    productStore.addSolutions(response.data.data);
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getSolutionsByCompany = async (companySlug) => {
  try {
    const response = await axios.get(`${getUrl}/product/solutions`, {
      params: { company: companySlug }
    });
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getSolutionDetails = async (slug) => {
  try {
    const response = await axios.get(`${getUrl}/product/solutions/${slug}`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getBrandDetails = async (slug) => {
  try {
    const response = await axios.get(`${getUrl}/product/brands/${slug}`);
    return response.data;
  } catch (error) {
    throw error;
  }
};

export const getLineDetails = async (id) => {
  try {
    const response = await axios.get(`${getUrl}/product/lines/${id}`);
    return response.data.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getProductLists = async (params) => {
  try {
    const response = await axios.get(`${getUrl}/product/lists`, {
      params,
    });

    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};

export const getDetails = async (slug) => {
  try {
    const response = await axios.get(`${getUrl}/product/detail/${slug}`);
    return response.data;
  } catch (error) {
    throw error.response?.data?.message || error.message;
  }
};
